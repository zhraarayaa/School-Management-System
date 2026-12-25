<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasArchiveScope
{
    protected static function bootHasArchiveScope(): void
    {
        static::addGlobalScope('not_archived', function (Builder $builder) {
            $builder->where($builder->qualifyColumn('archived'), 0);
        });
    }

    public function scopeOnlyArchived(Builder $query): Builder
    {
        return $query->withoutGlobalScope('not_archived')
            ->where($query->qualifyColumn('archived'), 1);
    }

    public function scopeWithArchived(Builder $query): Builder
    {
        return $query->withoutGlobalScope('not_archived');
    }
}
