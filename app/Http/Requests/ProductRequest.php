<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Capturamos el ID del producto desde la ruta
        // Usamos $this->route('product') o $this->route('id') según tu archivo de rutas
        $productId = $this->route('product') ?: $this->route('id');

        return match ($this->method()) {
            'POST' => [
                'name'        => 'required|string|max:255|unique:products,name',
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ],
            'PUT', 'PATCH' => [
                // Usamos Rule::unique para mayor claridad al ignorar el ID actual
                'name'        => ['sometimes', 'required', 'string', 'max:255', Rule::unique('products')->ignore($productId)],
                'description' => 'sometimes|nullable|string',
                'price'       => 'sometimes|required|numeric|min:0',
                'stock'       => 'sometimes|required|integer|min:0',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ],
            default => [],
        };
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'El nombre del producto es obligatorio.',
            'name.unique'          => 'Ya existe un producto con este nombre.',
            'price.required'       => 'El precio es obligatorio.',
            'price.numeric'        => 'El precio debe ser un valor numérico.',
            'stock.required'       => 'Debes indicar cuántos productos hay en stock.',
            'image.image'          => 'El archivo debe ser una imagen.',
            'image.mimes'          => 'La imagen debe ser formato: jpeg, png, jpg o gif.',
            'image.max'            => 'La imagen no debe pesar más de 2MB.',
        ];
    }
}
