<?php

namespace App\Services;

use App\Models\Facture;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CommercialDocument
{
    public static function totals(int $gross, int $discount, int $tax): array
    {
        // Basis points, rounded half up to one cent after each adjustment.
        $percentage = static fn (int $amount, int $bp) => intdiv($amount, 10000) * $bp + intdiv(($amount % 10000) * $bp + 5000, 10000);
        $rebate = $percentage($gross, $discount);
        $net = $gross - $rebate;
        $vat = $percentage($net, $tax);
        $total = $net + $vat;
        if ($total > 999999999999999) {
            throw ValidationException::withMessages(['products' => 'Le total TTC dépasse le montant autorisé.']);
        }

        return compact('gross', 'rebate', 'net', 'vat', 'total');
    }

    public static function breakdown(Model $document): array
    {
        $gross = $document->products->sum(fn ($line) => (int) round($line->prix_unitaire * 100) * $line->quantite);

        return self::totals($gross, (int) $document->discount_bp, (int) $document->tax_bp);
    }

    public static function number(Model $document, string $prefix): string
    {
        return sprintf('%s-%s-%04d', $prefix, $document->date->format('Y'), $document->id);
    }

    public function save(Request $request, Model $document, string $prefix): void
    {
        $percent = ['sometimes', 'required', 'numeric', 'between:0,100', 'decimal:0,2'];
        $data = $request->validate([
            'trimestre_id' => ['required', 'integer', new ExistsInCurrentOrganization('trimestres')],
            'date' => 'required|date', 'nom_client' => 'required|string|max:255',
            'adresse_client' => 'required|string|max:255', 'ice_client' => 'required|string|max:255',
            'discount' => $percent, 'vat' => $percent,
            'products' => 'required|array|min:1',
            'products.*' => 'required|array:reference,designation,unite,quantite,prix_unitaire',
            'products.*.reference' => 'nullable|string|max:255',
            'products.*.designation' => 'required|string|max:255', 'products.*.unite' => 'required|string|max:255',
            'products.*.quantite' => 'required|integer|min:1|max:2147483647',
            'products.*.prix_unitaire' => ['required', 'numeric', 'regex:/^[0-9]{1,13}([.][0-9]{1,2})?$/D'],
        ]);
        $lines = $data['products'];
        $issuer = $request->user()->organization->issuer();
        $tax = isset($data['vat']) ? (int) round($data['vat'] * 100) : ($document->tax_bp ?? (int) round($issuer['vat'] * 100));
        $discount = isset($data['discount']) ? (int) round($data['discount'] * 100) : ($document->discount_bp ?? 0);
        unset($data['products'],$data['discount'],$data['vat']);
        $gross = 0;
        foreach ($lines as $index => $line) {
            $lines[$index]['reference'] ??= '';
            $unit = JobBilling::cents($line['prix_unitaire']);
            if ($unit > intdiv(999999999999999 - $gross, (int) $line['quantite'])) {
                throw ValidationException::withMessages(['products' => 'Le montant HT dépasse la capacité de facturation.']);
            }
            $gross += $unit * $line['quantite'];
        }
        $data['total'] = JobBilling::amount(self::totals($gross, $discount, $tax)['total']);
        DB::transaction(function () use ($document, $issuer, $data, $lines, $tax, $discount, $prefix) {
            $new = ! $document->exists;
            if (! $new) {
                $document = $document->newQuery()->lockForUpdate()->findOrFail($document->id);
                abort_if($document instanceof Facture && $document->stage !== 'draft', 403);
                $document->products()->delete();
            }
            $document->fill($data);
            $document->discount_bp = $discount;
            $document->tax_bp = $tax;
            $document->issuer = $issuer;
            if ($new) {
                $document->numero = (string) Str::uuid();
                if ($document instanceof Facture) {
                    $document->stage = 'draft';
                }
            }
            $document->save();
            if ($new) {
                $document->update(['numero' => self::number($document, $prefix)]);
            }
            $document->products()->createMany($lines);
        });
    }
}
