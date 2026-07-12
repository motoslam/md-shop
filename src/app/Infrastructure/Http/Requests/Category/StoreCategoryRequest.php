<?php

namespace App\Infrastructure\Http\Requests\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                $this->slugUniqueRule(),
            ],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'sort_order' => ['sometimes', 'integer'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название категории обязательное поле.',
            'slug.unique' => 'Категория с таким slug уже существует на данном уровне.',
        ];
    }

    private function slugUniqueRule(): Unique
    {
        $parentId = $this->input('parent_id');

        return Rule::unique('categories', 'slug')->where(function ($query) use ($parentId) {
            if ($parentId === null) {
                return $query->whereNull('parent_id');
            }

            return $query->where('parent_id', $parentId);
        });
    }
}
