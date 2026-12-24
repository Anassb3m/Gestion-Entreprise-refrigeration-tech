<?php

namespace App\Services;

use App\Models\Article;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementService
{
    public function create(array $data): MouvementStock
    {
        return DB::transaction(function () use ($data) {
            $movement = MouvementStock::create($data);
            $changes = [];
            $this->addQuantityChange($changes, $data['article_id'] ?? null, $this->quantityDelta($data));
            $this->applyQuantityChanges($changes);

            return $movement;
        });
    }

    public function update(MouvementStock $movement, array $data): void
    {
        DB::transaction(function () use ($movement, $data) {
            $movement = MouvementStock::query()
                ->lockForUpdate()
                ->findOrFail($movement->getKey());

            $changes = [];
            $this->addQuantityChange($changes, $movement->article_id, -$this->quantityDelta($movement->toArray()));
            $this->addQuantityChange($changes, $data['article_id'] ?? null, $this->quantityDelta($data));

            $this->applyQuantityChanges($changes);
            $movement->update($data);
        });
    }

    public function delete(MouvementStock $movement): void
    {
        DB::transaction(function () use ($movement) {
            $movement = MouvementStock::query()
                ->lockForUpdate()
                ->findOrFail($movement->getKey());

            $changes = [];
            $this->addQuantityChange($changes, $movement->article_id, -$this->quantityDelta($movement->toArray()));
            $this->applyQuantityChanges($changes);

            $movement->delete();
        });
    }

    private function quantityDelta(array $movement): int
    {
        return match ($movement['type_operation']) {
            'entree', 'retour' => (int) ($movement['entree'] ?? 0),
            'sortie' => -(int) ($movement['sortie'] ?? 0),
            default => 0,
        };
    }

    private function addQuantityChange(array &$changes, int|string|null $articleId, int $delta): void
    {
        if ($articleId === null) {
            return;
        }

        $articleId = (int) $articleId;
        $changes[$articleId] = ($changes[$articleId] ?? 0) + $delta;
    }

    private function applyQuantityChanges(array $changes): void
    {
        $changes = array_filter($changes);
        if ($changes === []) {
            return;
        }

        $articles = Article::withTrashed()
            ->whereIn('id', array_keys($changes))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($changes as $articleId => $delta) {
            $article = $articles->get($articleId);
            if (! $article) {
                throw ValidationException::withMessages([
                    'article_id' => 'L’article associé au mouvement est introuvable.',
                ]);
            }

            if ($article->quantite + $delta < 0) {
                throw ValidationException::withMessages([
                    'article_id' => 'Cette opération ferait passer le stock sous zéro.',
                ]);
            }
        }

        foreach ($changes as $articleId => $delta) {
            $article = $articles->get($articleId);
            $article->quantite += $delta;
            $article->save();
        }
    }
}
