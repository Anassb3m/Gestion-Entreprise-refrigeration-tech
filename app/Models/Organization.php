<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'country_code',
        'currency',
        'locale',
        'timezone',
    ];

    // Mirror the migration defaults on newly created in-memory models.
    // Carbon 3 requires an explicit timezone instead of accepting null.
    protected $attributes = [
        'country_code' => 'MA',
        'currency' => 'MAD',
        'locale' => 'fr',
        'timezone' => 'Africa/Casablanca',
    ];

    protected $casts = ['billing_profile' => 'array'];

    public function issuer(): array
    {
        return ['demo' => $this->slug === 'azur-demo', 'name' => $this->name, 'currency' => $this->currency ?? 'MAD'] + ($this->billing_profile ?? []) + [
            'mark' => mb_strtoupper(mb_substr($this->name, 0, 2)), 'vat' => 0,
            'address' => '', 'phone' => '', 'email' => '', 'ice' => '', 'if' => '', 'rc' => '', 'tp' => '', 'cnss' => '',
            'bank' => '', 'rib' => '', 'terms' => 'Paiement à réception', 'footer' => '',
        ];
    }

    public function snapshotMissingIssuers(): void
    {
        foreach (['factures', 'devis', 'bon_commandes', 'bon_livraisons'] as $table) {
            \Illuminate\Support\Facades\DB::table($table)->where('organization_id', $this->id)->whereNull('issuer')->update(['issuer' => json_encode($this->issuer(), JSON_THROW_ON_ERROR)]);
        }
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
