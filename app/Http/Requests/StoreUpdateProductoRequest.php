<?php

namespace App\Http\Requests;

use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $producto = $this->route('producto');
        $id = $producto instanceof Producto ? $producto->id : null;

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'sku' => [
                'required',
                'string',
                'max:40',
                Rule::unique('productos', 'sku')->ignore($id),
            ],
            'categoria' => ['required', 'string', Rule::in(['Tenis', 'Camisas', 'Buzos', 'Pantalones', 'Accesorios'])],
            'talla' => ['nullable', 'string', 'max:20'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar 120 caracteres.',
            'sku.required' => 'El SKU es obligatorio.',
            'sku.unique' => 'El SKU ya existe.',
            'sku.max' => 'El SKU no puede superar 40 caracteres.',
            'categoria.required' => 'La categoría es obligatoria.',
            'categoria.in' => 'La categoría seleccionada no es válida.',
            'talla.max' => 'La talla no puede superar 20 caracteres.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio no puede ser negativo.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
        ];
    }
}
