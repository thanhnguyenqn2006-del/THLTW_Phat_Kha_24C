<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('slug') || $this->has('name')) {
            $merge['slug'] = Str::slug($this->input('slug') ?: (string) $this->input('name'));
        }

        if ($this->has('status') && !$this->has('is_active')) {
            $merge['is_active'] = $this->input('status');
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        $routeParam = $this->route('category');
        $id = is_object($routeParam) ? $routeParam->id : ($routeParam !== null ? (int) $routeParam : null);
        $isCreate = $this->isMethod('post');

        return [
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn($id !== null ? [$id] : []),
            ],
            'name' => [$isCreate ? 'required' : 'sometimes', 'required', 'string', 'max:150'],
            'slug' => [
                $isCreate ? 'required' : 'sometimes',
                'required',
                'string',
                'max:170',
                Rule::unique('categories', 'slug')->ignore($id),
            ],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.max' => 'Tên danh mục tối đa 150 ký tự.',
            'slug.required' => 'Vui lòng nhập slug danh mục.',
            'slug.unique' => 'Slug đã tồn tại, hãy đổi tên hoặc nhập slug khác.',
            'parent_id.exists' => 'Danh mục cha không tồn tại.',
            'parent_id.not_in' => 'Không thể chọn chính danh mục này làm danh mục cha.',
            'is_active.boolean' => 'Trạng thái chỉ nhận 0 hoặc 1.',
        ];
    }
}
