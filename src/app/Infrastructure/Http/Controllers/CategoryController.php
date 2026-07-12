<?php

namespace App\Infrastructure\Http\Controllers;

use App\Application\Actions\CreateCategoryAction;
use App\Application\Actions\UpdateCategoryAction;
use App\Application\DTO\Category\CreateCategoryDto;
use App\Application\DTO\Category\UpdateCategoryDto;
use App\Domain\Repositories\CategoryRepositoryInterface;
use App\Infrastructure\Http\Requests\Category\StoreCategoryRequest;
use App\Infrastructure\Http\Requests\Category\UpdateCategoryRequest;
use App\Infrastructure\Http\Resources\CategoryCollection;
use App\Infrastructure\Http\Resources\CategoryResource;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CreateCategoryAction        $createCategoryAction,
        private readonly UpdateCategoryAction        $updateCategoryAction,
        private readonly CategoryRepositoryInterface $categoryRepository,
    )
    {
    }

    public function index(): JsonResponse
    {
        $categories = $this->categoryRepository->getAll();

        return response()->json(new CategoryCollection($categories));
    }

    public function tree(): JsonResponse
    {
        $categories = $this->categoryRepository->getTree();

        return response()->json(new CategoryCollection($categories));
    }

    public function show(int $id): JsonResponse
    {
        $category = $this->categoryRepository->findById($id);

        return response()->json(new CategoryResource($category));
    }


    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $dto = new CreateCategoryDto(
            name: $request->name,
            slug: $request->slug ?? null,
            parentId: $request->parent_id ?? null,
            sortOrder: $request->sort_order ?? 0,
            isActive: $request->is_active ?? null
        );

        $category = $this->createCategoryAction->execute($dto);

        return response()->json(new CategoryResource($category));
    }

    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $dto = $request->toDto();

        $category = $this->updateCategoryAction->execute($id, $dto);

        return response()->json(new CategoryResource($category));
    }

    public function destroy(int $id): JsonResponse
    {

    }

}
