<?php

namespace App\Rules;

use App\Support\CurrentOrganization;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class EquipmentAssetAtSite implements ValidationRule
{
    public function __construct(private int $siteId) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $organizationId = app(CurrentOrganization::class)->id();

        if ($organizationId === null || ! DB::table('equipment_assets')
            ->where('id', $value)
            ->where('organization_id', $organizationId)
            ->where('customer_site_id', $this->siteId)
            ->exists()) {
            $fail('The selected equipment does not belong to this site.');
        }
    }
}
