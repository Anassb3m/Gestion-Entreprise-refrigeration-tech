<?php

namespace App\Rules;

use App\Support\CurrentOrganization;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ExistsInCurrentOrganization implements Rule
{
    public function __construct(private string $table) {}

    public function passes($attribute, $value): bool
    {
        $organizationId = app(CurrentOrganization::class)->id();

        return $organizationId !== null
            && DB::table($this->table)
                ->where('id', $value)
                ->where('organization_id', $organizationId)
                ->exists();
    }

    public function message(): string
    {
        return 'The selected :attribute is invalid for this organization.';
    }
}
