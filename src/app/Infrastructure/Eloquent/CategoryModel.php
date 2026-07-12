<?php

namespace App\Infrastructure\Eloquent;

use App\Infrastructure\Eloquent\Traits\HasSortedScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Infrastructure\Eloquent\Traits\HasActiveScope;

/**
 * @property int $id
 * @property string $slug
 * @property string $name
 * @property int $parent_id
 * @property bool $is_active
 * @property int $sort_order
 */
#[Fillable(['id', 'name', 'slug', 'is_active', 'sort_order', 'parent_id'])]
#[Table(name: 'categories')]
class CategoryModel extends Model
{
    use HasActiveScope, HasSortedScope;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function descendants(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->with('descendants');
    }
}
