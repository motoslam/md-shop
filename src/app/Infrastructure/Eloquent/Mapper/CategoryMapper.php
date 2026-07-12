<?php

namespace App\Infrastructure\Eloquent\Mapper;

use App\Domain\Entities\Category;
use App\Infrastructure\Eloquent\CategoryModel;

final class CategoryMapper
{
    public function toEntity(CategoryModel $model): Category
    {
        return new Category(
            id: $model->id,
            name: $model->name,
            slug: $model->slug,
            parentId: $model->parent_id,
            isActive: $model->is_active,
            sortOrder: $model->sort_order,
        );
    }

    public function toEloquent(Category $entity, CategoryModel $model): CategoryModel
    {
        $model->slug = $entity->slug;
        $model->name = $entity->name;
        $model->parent_id = $entity->parentId;
        $model->is_active = $entity->isActive;
        $model->sort_order = $entity->sortOrder;

        return $model;
    }
}
