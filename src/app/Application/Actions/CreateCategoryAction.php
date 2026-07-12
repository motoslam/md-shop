<?php

namespace App\Application\Actions;

use App\Application\DTO\Category\CreateCategoryDto;
use App\Domain\Entities\Category;
use App\Domain\Repositories\CategoryRepositoryInterface;
use App\Domain\Services\CategorySlugGenerator;

readonly class CreateCategoryAction
{
    public function __construct(
        private CategoryRepositoryInterface $repository,
        private CategorySlugGenerator $slugGenerator
    ) {}

    public function execute(CreateCategoryDto $dto): Category
    {
        $slug = $this->slugGenerator->generate(
            name: $dto->name,
            parentId: $dto->parentId,
            customSlug: $dto->slug
        );

        $category = Category::draft(
            name: $dto->name,
            slug: $slug,
            parentId: $dto->parentId,
            isActive: $dto->isActive,
            sortOrder: $dto->sortOrder
        );

        return $this->repository->save($category);
    }
}
