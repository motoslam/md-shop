<?php

namespace App\Infrastructure\Eloquent;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Infrastructure\Eloquent\Traits\HasActiveScope;

#[Fillable(['name', 'slug', 'description', 'attributes', 'sort_order', 'is_active', 'category_id'])]
#[Table(name: 'products')]
class ProductModel extends Model
{
    use HasActiveScope;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'attributes' => 'array',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('sort_order');
    }

    public function descendants(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->with('descendants')
            ->orderBy('sort_order');
    }
}
