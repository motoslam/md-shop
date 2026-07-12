<?php

namespace App\Application\Actions;

use App\Application\DTO\Category\UpdateCategoryDto;
use App\Domain\Entities\Category;
use App\Domain\Repositories\CategoryRepositoryInterface;

readonly class UpdateCategoryAction
{
    public function __construct(
        private CategoryRepositoryInterface $repository,
    ) {}

    public function execute(int $id, UpdateCategoryDto $dto): Category
    {
        $category = $this->repository->findById($id);

        if (!is_null($dto->name)) {
            $category->changeName($dto->name);
        }

        if (!is_null($dto->slug)) {
            $category->changeSlug($dto->slug);
        }

        if (!is_null($dto->parentId)) {
            $category->changeParent($dto->parentId);
        }

        if (!is_null($dto->sortOrder)) {
            $category->changeSortOrder($dto->sortOrder);
        }

        if (!is_null($dto->isActive)) {
            $category->changeActiveStatus($dto->isActive);
        }

        return $this->repository->save($category);
    }
}
