<?php

namespace App\Models\Concerns;

use App\Support\CurrentOrganization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

trait BelongsToOrganization
{
    protected static function bootBelongsToOrganization(): void
    {
        static::addGlobalScope('organization', function (Builder $builder): void {
            $organizationId = app(CurrentOrganization::class)->id();

            if ($organizationId === null) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where(
                $builder->getModel()->qualifyColumn('organization_id'),
                $organizationId
            );
        });

        static::creating(function (Model $model): void {
            $organizationId = app(CurrentOrganization::class)->id();

            if ($organizationId === null) {
                throw new LogicException('A current organization is required to create this record.');
            }

            if ($model->organization_id !== null && (int) $model->organization_id !== $organizationId) {
                throw new LogicException('A record cannot be created for another organization.');
            }

            $model->organization_id = $organizationId;
        });

        static::updating(function (Model $model): void {
            $organizationId = app(CurrentOrganization::class)->id();

            if ($organizationId === null || (int) $model->organization_id !== $organizationId) {
                throw new LogicException('A record cannot be updated outside its organization.');
            }
        });

        static::deleting(function (Model $model): void {
            $organizationId = app(CurrentOrganization::class)->id();

            if ($organizationId === null || (int) $model->organization_id !== $organizationId) {
                throw new LogicException('A record cannot be deleted outside its organization.');
            }
        });
    }
}
