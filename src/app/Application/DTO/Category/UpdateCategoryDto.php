<?php

namespace App\Application\DTO\Category;

readonly class UpdateCategoryDto
{
    public function __construct(
        public ?string $name,
        public ?string $parentId = null,
        public ?int $sortOrder = 0
    ) {}
}
