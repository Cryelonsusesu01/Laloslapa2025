<?php

namespace App\Http\Controllers\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'seller_id' => 'required|exists:sellers,id',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'sku' => 'required|string|max:255|unique:products,sku,' . $this->route('product'),
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_desc' => 'nullable|string',
            'long_desc' => 'nullable|string',
            'is_active' => 'boolean',
            'type' => 'required|in:simple,variable',
            'base_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:base_price',
            'stock_quantity' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'attributes' => 'nullable|array',
            'attributes.*' => 'string',
            'variants' => 'nullable|array',
            'variants.*.variant_name' => 'required|string|max:255',
            'variants.*.sku' => 'nullable|string|max:255',
            'variants.*.price_diff' => 'nullable|numeric',
            'variants.*.stock_quantity' => 'required|integer|min:0',
            'variants.*.attributes' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seller_id.required' => 'Seller is required.',
            'category_id.required' => 'Category is required.',
            'sku.required' => 'SKU is required.',
            'sku.unique' => 'SKU must be unique.',
            'name.required' => 'Product name is required.',
            'type.required' => 'Product type is required.',
            'base_price.required' => 'Base price is required.',
            'stock_quantity.required' => 'Stock quantity is required.',
            'sale_price.lt' => 'Sale price must be less than base price.',
        ];
    }
}
