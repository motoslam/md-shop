<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Category;
use App\Domain\Exceptions\Category\CategoryNotFoundException;
use Illuminate\Support\Collection;

interface CategoryRepositoryInterface
{
    /**
     * Находит категорию по ID.
     *
     * @param int $id ID категории.
     * @return Category
     * @throws CategoryNotFoundException Если категория не найдена.
     */
    public function findById(int $id): Category;

    /**
     * Находит категорию по пути (например, "electronics/phones/iphone").
     *
     * @param string $path Путь к категории, разделенный слэшами.
     * @return Category
     * @throws CategoryNotFoundException Если категория не найдена по пути.
     */
    public function findByPath(string $path): Category;

    /**
     * Сохраняет категорию (создает или обновляет).
     *
     * @param Category $category Сущность категории.
     * @return Category Сохраненная сущность с обновленными данными.
     */
    public function save(Category $category): Category;

    /**
     * Возвращает все активные категории, отсортированные по порядку.
     *
     * @return Collection<Category>
     */
    public function getAll(): Collection;

    /**
     * Возвращает корневые категории (без родителя).
     *
     * @return Category[]
     */
    public function getRoots(): array;

    /**
     * Возвращает дерево категорий со вложенными потомками.
     *
     * @return Category[]
     */
    public function getTree(): array;

    /**
     * Проверяет существование категории с указанным slug в заданном родителе.
     *
     * @param string $slug Slug категории.
     * @param int|null $parentId ID родительской категории или null для корневых.
     * @return bool True, если категория существует, false в противном случае.
     */
    public function slugExists(string $slug, ?int $parentId): bool;
}
