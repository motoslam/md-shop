<?php

namespace App\Domain\Entities;

class Category
{
    /** @var array<Category> */
    private array $children = [];

    public function __construct(
        public readonly ?int $id,
        public string $name,
        public ?string $slug,
        public ?int $parentId = null,
        public bool $isActive = true,
        public int $sortOrder = 0
    ) {}

    public static function draft(
        string $name,
        string $slug = null,
        ?int $id = null,
        ?int $parentId = null,
        ?bool $isActive = null,
        ?int $sortOrder = 0,
    ): self {
        return new self(
            id: $id,
            name: $name,
            slug: $slug,
            parentId: $parentId,
            isActive: $isActive ?? true,
            sortOrder: $sortOrder ?? 0
        );
    }

    public function setChildren(array $children): self
    {
        $this->children = $children;
        return $this;
    }

    public function getChildren(): array
    {
        return $this->children;
    }

    public function hasChildren(): bool
    {
        return !empty($this->children);
    }

    public function addChild(Category $child): self
    {
        $this->children[] = $child;
        return $this;
    }

    public function getParentId(): ?string
    {
        return $this->parentId;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function changeName(string $name): void
    {
        $this->name = $name;
    }

    public function changeSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function changeParent(?int $parentId): void
    {
        $this->parentId = $parentId;
    }

    public function changeSortOrder(int $sortOrder): void
    {
        $this->sortOrder = $sortOrder;
    }

    public function changeActiveStatus(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

}
