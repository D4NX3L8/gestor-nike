@if ($errors->any())
    <div class="danger">
        <strong>Se encontraron errores:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@csrf

@php
    $categorias = ['Tenis', 'Camisas', 'Buzos', 'Pantalones', 'Accesorios'];
@endphp

<div class="field">
    <label for="nombre">Nombre</label>
    <input
        id="nombre"
        type="text"
        name="nombre"
        value="{{ old('nombre', $producto->nombre) }}"
        maxlength="120"
        placeholder="Ej. Air Max Pulse"
    >
</div>

<div class="field">
    <label for="sku">SKU</label>
    <input
        id="sku"
        type="text"
        name="sku"
        value="{{ old('sku', $producto->sku) }}"
        maxlength="40"
        placeholder="Ej. NK-1001-AM"
    >
</div>

<div class="field">
    <label for="categoria">Categoría</label>
    <select id="categoria" name="categoria">
        <option value="">Selecciona una categoría</option>
        @foreach ($categorias as $cat)
            <option value="{{ $cat }}" @selected(old('categoria', $producto->categoria) === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
</div>

<div class="field">
    <label for="talla">Talla <span class="field__optional">(opcional)</span></label>
    <input
        id="talla"
        type="text"
        name="talla"
        value="{{ old('talla', $producto->talla) }}"
        maxlength="20"
        placeholder="Ej. 42, M, XL"
    >
</div>

<div class="field-row">
    <div class="field">
        <label for="precio">Precio (COP)</label>
        <input
            id="precio"
            type="number"
            name="precio"
            value="{{ old('precio', $producto->precio) }}"
            min="0"
            step="0.01"
            placeholder="0.00"
        >
    </div>

    <div class="field">
        <label for="stock">Stock</label>
        <input
            id="stock"
            type="number"
            name="stock"
            value="{{ old('stock', $producto->stock ?? 0) }}"
            min="0"
            step="1"
            placeholder="0"
        >
    </div>
</div>

<button type="submit">
    {{ $buttonText ?? 'Guardar' }}
</button>
