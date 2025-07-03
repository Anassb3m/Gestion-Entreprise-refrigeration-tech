<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Fournisseur;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = Fournisseur::all();
        foreach ($fournisseurs as $fournisseur) {
            Article::create([
                'reference' => 'ART' . $fournisseur->id . 'A',
                'designation' => 'Produit A ' . $fournisseur->id,
                'unite' => 'U',
                'prix_achat' => 100 + $fournisseur->id,
                'prix_vente' => 150 + $fournisseur->id,
                'quantite' => 20,
                'emplacement' => 'Etagere ' . $fournisseur->id,
                'fournisseur_id' => $fournisseur->id,
            ]);
            Article::create([
                'reference' => 'ART' . $fournisseur->id . 'B',
                'designation' => 'Produit B ' . $fournisseur->id,
                'unite' => 'U',
                'prix_achat' => 120 + $fournisseur->id,
                'prix_vente' => 170 + $fournisseur->id,
                'quantite' => 15,
                'emplacement' => 'Etagere ' . ($fournisseur->id + 1),
                'fournisseur_id' => $fournisseur->id,
            ]);
        }
    }
}
