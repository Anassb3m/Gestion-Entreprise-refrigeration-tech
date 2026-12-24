<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tenantTables = [
        'clients',
        'fournisseurs',
        'employes',
        'articles',
        'cheques',
        'trimestres',
        'encaissement_clients',
        'gazoils',
        'mouvement_stocks',
        'operation_caisses',
        'reparations',
        'tache_plannings',
        'rapports',
        'factures',
        'facture_products',
        'facture_lignes',
        'devis',
        'devis_products',
        'bon_commandes',
        'bon_commande_products',
        'bon_livraisons',
        'bon_livraison_products',
    ];

    private array $numberedDocumentTables = [
        'factures',
        'devis',
        'bon_commandes',
        'bon_livraisons',
    ];

    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('slug')->unique();
            $table->char('country_code', 2)->default('MA');
            $table->char('currency', 3)->default('MAD');
            $table->string('locale', 10)->default('fr');
            $table->string('timezone', 64)->default('Africa/Casablanca');
            $table->timestamps();
        });

        $hasExistingData = DB::table('users')->exists();

        foreach ($this->tenantTables as $tableName) {
            if (DB::table($tableName)->exists()) {
                $hasExistingData = true;
                break;
            }
        }

        $legacyOrganizationId = null;

        if ($hasExistingData) {
            $legacyOrganizationId = DB::table('organizations')->insertGetId([
                'name' => 'Entreprise existante',
                'slug' => 'entreprise-existante',
                'country_code' => 'MA',
                'currency' => 'MAD',
                'locale' => 'fr',
                'timezone' => 'Africa/Casablanca',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('organization_id')
                ->nullable()
                ->index()
                ->constrained('organizations')
                ->restrictOnDelete();
        });

        foreach ($this->tenantTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->foreignId('organization_id')
                    ->nullable()
                    ->index()
                    ->constrained('organizations')
                    ->restrictOnDelete();
            });

            if ($legacyOrganizationId !== null) {
                DB::table($tableName)->whereNull('organization_id')->update([
                    'organization_id' => $legacyOrganizationId,
                ]);
            }
        }

        Schema::table('rapport_technician', function (Blueprint $table): void {
            $table->foreignId('organization_id')
                ->nullable()
                ->index()
                ->constrained('organizations')
                ->restrictOnDelete();
        });

        if ($legacyOrganizationId !== null) {
            DB::table('users')->whereNull('organization_id')->update([
                'organization_id' => $legacyOrganizationId,
            ]);

            DB::table('rapport_technician')
                ->orderBy('id')
                ->chunk(500, function ($records) use ($legacyOrganizationId): void {
                    foreach ($records as $record) {
                        $organizationId = DB::table('rapports')
                            ->where('id', $record->rapport_id)
                            ->value('organization_id') ?? $legacyOrganizationId;

                        DB::table('rapport_technician')
                            ->where('id', $record->id)
                            ->update(['organization_id' => $organizationId]);
                    }
                });
        }

        foreach ($this->numberedDocumentTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                $table->dropUnique($tableName.'_numero_unique');
                $table->unique(
                    ['organization_id', 'numero'],
                    $tableName.'_organization_numero_unique'
                );
            });
        }

        Schema::table('cheques', function (Blueprint $table): void {
            $table->unique(['organization_id', 'numero'], 'cheques_organization_numero_unique');
        });
    }

    public function down(): void
    {
        Schema::table('cheques', function (Blueprint $table): void {
            $table->dropUnique('cheques_organization_numero_unique');
        });

        foreach ($this->numberedDocumentTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                $table->dropUnique($tableName.'_organization_numero_unique');
                $table->unique('numero');
            });
        }

        Schema::table('rapport_technician', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('organization_id');
        });

        foreach (array_reverse($this->tenantTables) as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropConstrainedForeignId('organization_id');
            });
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('organization_id');
        });

        Schema::dropIfExists('organizations');
    }
};
