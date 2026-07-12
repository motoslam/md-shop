<?php

namespace App\Domain\Services;

use App\Domain\Repositories\CategoryRepositoryInterface;
use Illuminate\Support\Str;

readonly class CategorySlugGenerator
{
    public function __construct(
        private CategoryRepositoryInterface $repository
    )
    {
    }

    public function generate(string $name, ?int $parentId, ?string $customSlug = null): string
    {
        $baseSlug = $customSlug ?? Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while ($this->repository->slugExists($slug, $parentId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
