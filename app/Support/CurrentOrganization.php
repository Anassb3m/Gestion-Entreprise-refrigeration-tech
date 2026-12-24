<?php

namespace App\Support;

use App\Models\Organization;

class CurrentOrganization
{
    private ?int $organizationId = null;

    public function set(Organization $organization): void
    {
        $this->organizationId = $organization->getKey();
    }

    public function id(): ?int
    {
        return $this->organizationId;
    }
}
