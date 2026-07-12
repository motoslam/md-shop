<?php

namespace App\Application\DTO\Category;

readonly class CreateCategoryDto
{
    public function __construct(
        public string $name,
        public ?string $slug = null,
        public ?string $parentId = null,
        public ?int $sortOrder = 0,
        public ?bool $isActive = null
    ) {}
}
