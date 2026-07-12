<?php

namespace App\Infrastructure\Http\Requests\Category;

use App\Application\DTO\Category\UpdateCategoryDto;
use App\Infrastructure\Eloquent\CategoryModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Validation\Validator;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'min:2'
            ],
            'slug' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                $this->uniqueSlugRule(),
            ],
            'parent_id' => [
                'sometimes',
                'integer',
                'exists:categories,id',
                'not_in:' . $this->getCategoryId(),
            ],
            'sort_order' => [
                'sometimes',
                'integer',
                'min:0'
            ],
            'is_active' => [
                'sometimes',
                'boolean'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.max' => 'Название должно содержать максимум :max символов.',
            'name.min' => 'Название должно содержать минимум :min символа.',
            'slug.unique' => 'Категория с таким URL уже существует на данном уровне.',
            'slug.regex' => 'URL может содержать только строчные буквы, цифры и дефисы.',
            'parent_id.exists' => 'Указанная родительская категория не найдена.',
            'parent_id.not_in' => 'Категория не может быть родителем самой себя.',
            'sort_order.min' => 'Порядок сортировки не может быть отрицательным.',
        ];
    }

    private function uniqueSlugRule(): Unique
    {
        $categoryId = $this->getCategoryId();
        $parentId = $this->input('parent_id');

        return Rule::unique('categories', 'slug')
            ->where('parent_id', $parentId)
            ->ignore($categoryId);
    }

    private function getCategoryId(): ?int
    {
        $category = $this->route('id');

        if (is_object($category) && method_exists($category, 'getKey')) {
            return $category->getKey();
        }

        return is_numeric($category) ? (int) $category : null;
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (empty($this->validated())) {
                    $validator->errors()->add(
                        'request',
                        'Необходимо передать хотя бы одно поле для обновления.'
                    );
                }

                if ($this->filled('parent_id')) {
                    $categoryId = $this->getCategoryId();
                    $newParentId = (int) $this->input('parent_id');

                    if ($this->isRecurse($categoryId, $newParentId)) {
                        $validator->errors()->add(
                            'parent_id',
                            'Категория не может быть родителем самой себя или своего потомка.'
                        );
                    }
                }
            }
        ];
    }

    public function toDto(): UpdateCategoryDto
    {
        return UpdateCategoryDto::fromRequest($this);
    }

    private function isRecurse(int $categoryId, int $parentId): bool
    {
        if ($categoryId === $parentId) {
            return true;
        }

        return $this->isDescendant($categoryId, $parentId);
    }

    private function isDescendant(int $categoryId, int $targetId): bool
    {
        $currentId = $targetId;

        while ($currentId !== null) {
            $category = CategoryModel::find($currentId);

            if (!$category) {
                return false;
            }

            if ($category->id === $categoryId) {
                return true;
            }

            $currentId = $category->parent_id;
        }

        return false;
    }
}
