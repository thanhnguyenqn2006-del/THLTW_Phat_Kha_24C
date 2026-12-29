<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $routeParam = $this->route('product');
        $id = is_object($routeParam) ? $routeParam->id : ($routeParam !== null ? (int) $routeParam : null);
        $isCreate = $this->isMethod('post');

        return [
            'category_id' => [
                $isCreate ? 'required' : 'sometimes',
                'required',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')],
            'name' => [$isCreate ? 'required' : 'sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                $isCreate ? 'required' : 'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($id),
            ],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($id)],
            'thumbnail' => ['nullable', 'string', 'max:500'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => [$isCreate ? 'required' : 'sometimes', 'required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'sold_count' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'variants' => ['nullable', 'array'],
            'variants.*.sku' => ['required_with:variants', 'string', 'max:100', 'unique:product_variants,sku'],
            'variants.*.name' => ['required_with:variants', 'string', 'max:255'],
            'variants.*.color' => ['nullable', 'string', 'max:100'],
            'variants.*.size' => ['nullable', 'string', 'max:100'],
            'variants.*.material' => ['nullable', 'string', 'max:150'],
            'variants.*.price' => ['required_with:variants', 'numeric', 'min:0'],
            'variants.*.sale_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['sometimes', 'integer', 'min:0'],
            'variants.*.image' => ['nullable', 'string', 'max:500'],
            'variants.*.is_default' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists' => 'Danh mục không tồn tại.',
            'brand_id.exists' => 'Thương hiệu không tồn tại.',
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'slug.required' => 'Vui lòng nhập slug sản phẩm.',
            'slug.unique' => 'Slug sản phẩm đã tồn tại, hãy đổi tên hoặc nhập slug khác.',
            'sku.unique' => 'Mã SKU đã tồn tại.',
            'price.required' => 'Vui lòng nhập giá sản phẩm.',
            'price.min' => 'Giá sản phẩm phải lớn hơn hoặc bằng 0.',
            'stock.min' => 'Tồn kho không được nhỏ hơn 0.',
            'is_active.boolean' => 'Trạng thái chỉ nhận 0 hoặc 1.',
        ];
    }
}
