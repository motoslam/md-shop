<?php

declare(strict_types=1);

namespace App\Infrastructure\Eloquent\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSortedScope
{
    public function scopeSorted(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
