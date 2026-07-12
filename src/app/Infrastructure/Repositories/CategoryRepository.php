<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Category;
use App\Domain\Exceptions\Category\CategoryNotFoundException;
use App\Domain\Repositories\CategoryRepositoryInterface;
use App\Infrastructure\Eloquent\CategoryModel;
use App\Infrastructure\Eloquent\Mapper\CategoryMapper;
use Illuminate\Support\Collection;

readonly class CategoryRepository implements CategoryRepositoryInterface
{

    public function __construct(
        private CategoryMapper $mapper
    ){}

    public function findById(int $id): Category
    {
        $model = CategoryModel::active()->find($id);

        if (!$model) {
            throw new CategoryNotFoundException("Категория с ID {$id} не найдена.");
        }

        return $this->mapper->toEntity($model);
    }

    public function findByPath(string $path): Category
    {
        $slugs = collect(explode('/', trim($path, '/')))->filter();

        if ($slugs->isEmpty()) {
            throw new CategoryNotFoundException();
        }

        $parentId = null;
        $lastModel = null;

        foreach ($slugs as $slug) {
            $lastModel = CategoryModel::active()->where('slug', $slug)
                ->when($parentId === null,
                    fn ($q) => $q->whereNull('parent_id'),
                    fn ($q) => $q->where('parent_id', $parentId)
                )
                ->first();

            if (!$lastModel) {
                throw new CategoryNotFoundException(
                    "Категория не найдена по пути: {$path}"
                );
            }

            $parentId = $lastModel->id;
        }

        return $this->mapper->toEntity($lastModel);
    }

    public function save(Category $category): Category
    {
        $model = CategoryModel::findOrNew($category->id);

        $this->mapper->toEloquent($category, $model);

        $model->save();

        return $this->mapper->toEntity($model);
    }

    public function getAll(): Collection
    {
        return CategoryModel::active()
            ->sorted()
            ->get()
            ->map($this->mapper->toEntity(...));
    }

    public function getRoots(): array
    {
        $models = CategoryModel::active()
            ->whereNull('parent_id')
            ->sorted()
            ->get();

        return $models->map(fn ($m) => $this->mapper->toEntity($m))->toArray();
    }

    public function getTree(): array
    {
        $models = CategoryModel::active()
            ->with('descendants')
            ->sorted()
            ->get();

        $entities = [];
        foreach ($models as $model) {
            $entities[$model->id] = $this->mapper->toEntity($model);
        }

        $tree = [];
        foreach ($entities as $category) {
            $parentId = $category->getParentId();

            if ($parentId === null) {
                $tree[] = $category;
            } elseif (isset($entities[$parentId])) {
                $entities[$parentId]->addChild($category);
            }
        }

        $this->sortTree($tree);

        return $tree;
    }

    private function sortTree(array &$tree): void
    {
        usort($tree, fn (Category $a, Category $b) => $a->getSortOrder() <=> $b->getSortOrder());

        foreach ($tree as $category) {
            $children = $category->getChildren();
            $this->sortTree($children);
            $category->setChildren($children);
        }
    }

    public function slugExists(string $slug, ?int $parentId): bool
    {
        $query = CategoryModel::where('slug', $slug);

        if ($parentId === null) {
            $query->whereNull('parent_id');
        } else {
            $query->where('parent_id', $parentId);
        }

        return $query->exists();
    }
}
