<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Client;
use App\Models\CustomerSite;
use App\Models\Devis;
use App\Models\Employe;
use App\Models\EncaissementClient;
use App\Models\EquipmentAsset;
use App\Models\Facture;
use App\Models\Organization;
use App\Models\Rapport;
use App\Models\Trimestre;
use App\Models\User;
use App\Services\WorkOrderService;
use App\Support\CurrentOrganization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ServiceDemoSeeder extends Seeder
{
    public function run(WorkOrderService $service, CurrentOrganization $context): void
    {
        if (! app()->environment('local', 'testing') || DB::getDriverName() !== 'sqlite'
            || ! in_array(basename(DB::connection()->getDatabaseName()), ['service-demo.sqlite', ':memory:'], true)) {
            throw new \LogicException('Use the dedicated local service-demo.sqlite database.');
        }
        if ($company = Organization::where('slug', 'azur-demo')->first()) {
            if ($company->billing_profile === null) {
                $this->demoIdentity($company);
            }
            $context->set($company);
            User::where('organization_id', $company->id)
                ->whereIn('username', ['demo.manager', 'demo.salma', 'demo.yassine'])
                ->whereNull('password_set_at')
                ->update(['password_set_at' => now()]);
            $this->commercialHistory();
            Organization::where('slug', 'azur-demo')->firstOrFail()->snapshotMissingIssuers();
            $this->command?->info('Demo already installed. Existing changes preserved.');

            return;
        }

        DB::transaction(function () use ($context, $service) {
            $company = Organization::create(['name' => 'Azur Froid Démo', 'slug' => 'azur-demo', 'timezone' => 'Africa/Casablanca']);
            if ($company->billing_profile === null) {
                $this->demoIdentity($company);
            }
            $context->set($company);
            $manager = $this->account($company, 'demo.manager');
            foreach (['salma' => 'Salma Benali', 'yassine' => 'Yassine Amrani'] as $key => $name) {
                $employee = Employe::create(['nom' => $name, 'fonction' => 'Frigoriste']);
                $team[$key] = $this->account($company, 'demo.'.$key, $employee);
            }
            foreach ([
                ['Marché Safran', 'Magasin Maarif', 'Casablanca', 'Chambre froide positive'],
                ['Les Tables Bleues', 'Cuisine centrale', 'Mohammedia', 'Vitrine réfrigérée'],
                ['Hôtel Rive Sud', 'Terrasse technique', 'Casablanca', 'Groupe de climatisation'],
                ['Verger des Dunes', 'Entrepôt logistique', 'Bouskoura', 'Chambre négative'],
            ] as $i => [$name,$location,$city,$type]) {
                $client = Client::create(['nom' => $name, 'adresse' => $city]);
                $site = CustomerSite::create(['client_id' => $client->id, 'name' => $location, 'city' => $city]);
                $assets[$i] = EquipmentAsset::create(['customer_site_id' => $site->id, 'asset_type' => $type, 'serial_number' => 'AZ-240'.($i + 1), 'status' => 'active']);
            }
            foreach ([['SON-10', 'Sonde de température', 85, 135, 8], ['FIL-08', 'Filtre déshydrateur', 62, 95, 12], ['VEN-25', 'Ventilateur axial', 320, 480, 3]] as [$ref,$label,$cost,$price,$qty]) {
                Article::create(['reference' => $ref, 'designation' => $label, 'unite' => 'pièce', 'prix_achat' => $cost, 'prix_vente' => $price, 'quantite' => $qty]);
            }
            $today = now($company->timezone)->toImmutable()->startOfDay();
            foreach ([
                [0, 'Panne de chambre froide', 'Température à 11 °C au lieu de 4 °C. Contacter le responsable à l’arrivée.', 'corrective', 'emergency', null, 0, 0, 'new'],
                [1, 'Entretien de la vitrine', 'Nettoyer le condenseur et contrôler les joints.', 'maintenance', 'high', 'salma', -1, 14, 'scheduled'],
                [2, 'Contrôle du groupe de climatisation', 'Vérifier le débit d’air et les filtres.', 'inspection', 'normal', 'salma', 0, 15, 'scheduled'],
                [3, 'Givre sur l’évaporateur', 'Contrôler le cycle de dégivrage.', 'corrective', 'high', 'yassine', 0, 9, 'in_progress'],
                [0, 'Réglage de la porte', 'Vérifier la fermeture et le joint.', 'maintenance', 'normal', 'salma', -1, 9, 'completed'],
                [1, 'Remplacement de sonde', 'Affichage instable en façade.', 'corrective', 'normal', 'yassine', -3, 10, 'reported'],
                [3, 'Visite trimestrielle', 'Relever les températures et vérifier les alarmes.', 'maintenance', 'normal', 'salma', 1, 11, 'scheduled'],
            ] as [$i,$title,$description,$category,$priority,$who,$day,$hour,$state]) {
                $asset = $assets[$i];
                $job = $service->create(compact('title', 'description', 'category', 'priority') + [
                    'customer_site_id' => $asset->customer_site_id, 'equipment_asset_id' => $asset->id,
                ], $manager);
                if (! $who) {
                    continue;
                }
                $tech = $team[$who];
                $start = $today->addDays($day)->setHour($hour);
                $job = $service->schedule($job, $tech->employe_id, $start->toDateTimeString(), $manager);
                if ($state === 'scheduled') {
                    continue;
                }
                $service->changeStatus($job, 'in_progress', $tech, null);
                if ($state === 'in_progress') {
                    continue;
                }
                $service->changeStatus($job, 'completed', $tech, null);
                if ($state === 'reported') {
                    $report = Rapport::create(['client_id' => $asset->site->client_id, 'work_order_id' => $job->id,
                        'start_date' => $start->toDateTimeString(), 'end_time' => '11:00:00', 'reason' => $title,
                        'work_report' => 'Sonde remplacée. Température stabilisée à 4 °C.', 'materials' => '1 sonde SON-10',
                        'created_by' => $tech->employe_id, 'created_by_user_id' => $tech->id]);
                    $report->technicians()->attach($tech->employe_id, ['organization_id' => $company->id]);
                }
            }
        });
        $this->commercialHistory();
        Organization::where('slug', 'azur-demo')->firstOrFail()->snapshotMissingIssuers();
    }

    private function demoIdentity(Organization $company): void
    {
        $company->billing_profile = [
            'mark' => 'AF', 'address' => '12, allée des Brises, quartier Démo, Casablanca, Maroc',
            'phone' => '+212 5 XX XX XX XX', 'email' => 'contact@azur-froid.example',
            'ice' => 'ICE-DEMO-001', 'if' => 'IF-DEMO-002', 'rc' => 'RC-DEMO-003',
            'tp' => 'TP-DEMO-004', 'cnss' => 'CNSS-DEMO-005', 'bank' => 'Banque Exemple',
            'rib' => 'RIB-DEMO-XXXX-XXXX-XXXX', 'vat' => '0.00',
            'terms' => 'Règlement sous 30 jours par virement. Indiquer le numéro du document.',
            'footer' => 'Froid commercial · Climatisation · Maintenance',
        ];
        $company->save();
    }

    private function commercialHistory(): void
    {
        if (Facture::withTrashed()->where('numero', 'DEMO-F-001')->exists()) {
            return;
        }
        DB::transaction(function () {
            $clients = Client::orderBy('id')->take(4)->get();
            if ($clients->count() < 4) {
                return;
            }
            $today = now('Africa/Casablanca')->startOfDay();
            foreach ([
                [0, 5, 'Entretien des chambres froides', 2, 640],
                [1, 4, 'Contrôle des vitrines', 3, 370],
                [2, 3, 'Révision de climatisation', 4, 580],
                [3, 2, 'Contrôle des alarmes', 2, 850],
                [0, 1, 'Maintenance préventive', 3, 940],
                [1, 0, 'Remplacement de sonde et déplacement', 1, 485],
                [2, 0, 'Remplacement de ventilateurs', 3, 750],
                [3, 0, 'Contrat de maintenance annuel', 1, 6400],
            ] as $i => [$clientIndex,$months,$label,$quantity,$price]) {
                $client = $clients[$clientIndex];
                $date = $today->copy()->subMonthsNoOverflow($months);
                $quarter = Trimestre::firstOrCreate(['annee' => $date->year, 'numero' => $date->quarter], ['nom' => "T{$date->quarter} {$date->year}"]);
                $invoice = $i < 6;
                $model = $invoice ? Facture::class : Devis::class;
                $doc = $model::create([
                    'numero' => sprintf('DEMO-%s-%03d', $invoice ? 'F' : 'D', $i + 1),
                    'date' => $date->toDateString(), 'nom_client' => $client->nom, 'adresse_client' => $client->adresse,
                    'ice_client' => 'DEMO-'.($clientIndex + 1), 'trimestre_id' => $quarter->id, 'total' => $quantity * $price,
                ]);
                $doc->products()->create(['reference' => 'SRV-'.($i + 1), 'designation' => $label, 'unite' => 'forfait', 'quantite' => $quantity, 'prix_unitaire' => $price]);
                if ($months > 0) {
                    EncaissementClient::create(['client_id' => $client->id, 'date' => $date->toDateString(), 'description' => $label,
                        'facture_associee' => $doc->numero, 'montant_debit' => $doc->total, 'regle' => true, 'encaisse_par' => 'Virement']);
                }
            }
        });
    }

    private function account(Organization $company, string $username, ?Employe $employee = null): User
    {
        $user = new User(['username' => $username, 'password' => Hash::make((string) (config('demo.seed_password') ?: \Illuminate\Support\Str::random(48))), 'role' => $employee ? 'technicien' : 'manager', 'employe_id' => $employee?->id]);
        $user->organization()->associate($company);
        $user->password_set_at = now();
        $user->save();

        return $user;
    }
}
