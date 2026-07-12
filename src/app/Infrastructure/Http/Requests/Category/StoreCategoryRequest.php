<?php

namespace App\Infrastructure\Http\Requests\Category;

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
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2'
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                $this->uniqueSlugRule(),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id'
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0'
            ],
            'is_active' => [
                'nullable',
                'boolean'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название категории обязательно для заполнения.',
            'name.min' => 'Название должно содержать минимум :min символа.',
            'slug.unique' => 'Категория с таким URL уже существует на данном уровне.',
            'slug.regex' => 'URL может содержать только строчные буквы, цифры и дефисы.',
            'parent_id.exists' => 'Указанная родительская категория не найдена.',
            'sort_order.min' => 'Порядок сортировки не может быть отрицательным.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('is_active')) {
            $this->merge(['is_active' => true]);
        }
    }

    private function uniqueSlugRule(): Unique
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
