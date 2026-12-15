<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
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
        $routeParam = $this->route('brand');
        $id = is_object($routeParam) ? $routeParam->id : ($routeParam !== null ? (int) $routeParam : null);
        $isCreate = $this->isMethod('post');

        return [
            'name' => [$isCreate ? 'required' : 'sometimes', 'required', 'string', 'max:150'],
            'slug' => [
                $isCreate ? 'required' : 'sometimes',
                'required',
                'string',
                'max:170',
                Rule::unique('brands', 'slug')->ignore($id),
            ],
            'logo' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên thương hiệu.',
            'name.max' => 'Tên thương hiệu tối đa 150 ký tự.',
            'slug.required' => 'Vui lòng nhập slug thương hiệu.',
            'slug.unique' => 'Slug đã tồn tại, hãy đổi tên hoặc nhập slug khác.',
            'is_active.boolean' => 'Trạng thái chỉ nhận 0 hoặc 1.',
        ];
    }
}
