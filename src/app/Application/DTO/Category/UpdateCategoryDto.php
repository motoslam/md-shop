<?php

namespace App\Application\DTO\Category;

use App\Infrastructure\Http\Requests\Category\UpdateCategoryRequest;

readonly class UpdateCategoryDto
{
    public function __construct(
        public ?string $name = null,
        public ?string $slug = null,
        public ?int $parentId = null,
        public ?int $sortOrder = null,
        public ?bool $isActive = null,
    ) {}

    public static function fromRequest(UpdateCategoryRequest $request): self
    {
        $data = $request->validated();

        $mapping = [
            'name' => 'name',
            'slug' => 'slug',
            'parent_id' => 'parentId',
            'sort_order' => 'sortOrder',
            'is_active' => 'isActive',
        ];

        $args = [];
        foreach ($mapping as $requestKey => $dtoKey) {
            $args[$dtoKey] = $data[$requestKey] ?? null;
        }

        return new self(...$args);
    }
}
