<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Facture;
use App\Models\Trimestre;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JobBilling
{
    public static function amount(int $cents): string
    {
        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }

    public static function cents(string $amount): int
    {
        [$whole,$fraction] = array_pad(explode('.', $amount), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public function consume(WorkOrder $order, int $articleId, int $qty, User $user): void
    {
        DB::transaction(function () use ($order, $articleId, $qty, $user) {
            $job = WorkOrder::lockForUpdate()->findOrFail($order->id);
            Gate::authorize('view', $job);
            if ($job->status !== 'in_progress') {
                throw ValidationException::withMessages(['article_id' => 'Démarrez la visite avant de déclarer une pièce.']);
            }
            $existing = $job->parts()->where('article_id', $articleId)->first();
            if ($existing) {
                if ((int) $existing->quantite !== $qty) {
                    throw ValidationException::withMessages(['article_id' => 'Cet article a déjà été enregistré avec une autre quantité.']);
                }

                return;
            }
            $article = Article::lockForUpdate()->findOrFail($articleId);
            $price = (int) round($article->prix_vente * 100);
            if ($article->quantite < $qty || $price < 0 || $price > intdiv(999999999999999, $qty)) {
                throw ValidationException::withMessages(['article_id' => 'Stock insuffisant ou prix de vente incorrect.']);
            }
            $article->decrement('quantite', $qty);
            $job->parts()->create($article->only(['designation', 'unite', 'reference']) + [
                'article_id' => $articleId, 'quantite' => $qty, 'unit_cents' => $price, 'user_id' => $user->id,
            ]);
        });
    }

    public function prepare(WorkOrder $order, int $labor, string $ice, int $tax): void
    {
        DB::transaction(function () use ($order, $labor, $ice, $tax) {
            $job = WorkOrder::lockForUpdate()->findOrFail($order->id);
            if ($job->status !== 'completed' || ! $job->rapports()->exists() || $job->invoice()->exists()) {
                throw ValidationException::withMessages(['labor' => 'Terminez la visite et ajoutez un rapport avant la facturation.']);
            }
            $job->tax_bp = $tax;
            $job->labor_cents = $labor;
            $job->billing_ice = $ice;
            if ($job->draftSubtotal() > 999999999999999 || $job->draftTotal() < 1) {
                throw ValidationException::withMessages(['labor' => 'Le total doit être positif et respecter la capacité de facturation.']);
            }
            $job->save();
        });
    }

    public function issue(WorkOrder $order, User $user, int $expected, string $ice): Facture
    {
        return DB::transaction(function () use ($order, $user, $expected, $ice) {
            $job = WorkOrder::lockForUpdate()->findOrFail($order->id);
            if ($job->invoice) {
                return $job->invoice;
            }
            if ($job->status !== 'completed' || ! $job->rapports()->exists() || $job->labor_cents === null || $job->draftTotal() !== $expected || $job->billing_ice !== $ice) {
                throw ValidationException::withMessages(['draft' => 'Actualisez et vérifiez le brouillon.']);
            }
            $date = now($user->organization->timezone);
            $quarter = Trimestre::firstOrCreate(['annee' => $date->year, 'numero' => $date->quarter], ['nom' => "T{$date->quarter} {$date->year}"]);
            $client = $job->site->client;
            $invoice = $job->invoice()->create([
                'numero' => (string) Str::uuid(), 'trimestre_id' => $quarter->id, 'date' => $date->toDateString(),
                'nom_client' => $client->nom, 'adresse_client' => $client->adresse ?: ($job->site->address ?: ($job->site->city ?: 'Non renseignée')),
                'ice_client' => $ice, 'total' => self::amount($expected),
            ]);
            $invoice->issuer = $user->organization->issuer();
            $invoice->tax_bp = $job->tax_bp;
            $invoice->numero = CommercialDocument::number($invoice, 'FAC');
            $invoice->save();
            foreach ($job->parts as $part) {
                $invoice->products()->create($part->only(['reference', 'designation', 'quantite', 'unite']) + ['prix_unitaire' => self::amount($part->unit_cents)]);
            }
            if ($job->labor_cents > 0) {
                $invoice->products()->create(['designation' => 'Main-d’œuvre', 'reference' => '', 'unite' => 'forfait', 'quantite' => 1, 'prix_unitaire' => self::amount($job->labor_cents)]);
            }

            return $invoice;
        });
    }

    public function collect(Facture $invoice, int $amount, int $expected, User $user): void
    {
        DB::transaction(function () use ($invoice, $amount, $expected, $user) {
            $bill = Facture::lockForUpdate()->findOrFail($invoice->id);
            abort_unless($bill->workOrder && $bill->stage === 'issued', 404);
            if ($bill->balance() !== $expected || $amount < 1 || $amount > $expected) {
                throw ValidationException::withMessages(['amount' => 'Solde modifié ou montant incorrect. Vérifiez le reste à payer.']);
            }
            $bill->payments()->create([
                'client_id' => $bill->workOrder->site->client_id, 'date' => now($user->organization->timezone)->toDateString(),
                'description' => 'Paiement intervention', 'facture_associee' => $bill->numero, 'montant_debit' => self::amount($amount),
                'regle' => true, 'encaisse_par' => $user->username,
            ]);
        });
    }
}
