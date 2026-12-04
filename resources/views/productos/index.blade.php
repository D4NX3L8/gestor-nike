@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="page-intro">
        <span class="eyebrow">CATÁLOGO</span>
        <h1>Productos</h1>
        <p>Gestiona la colección Nike: tenis, camisas, buzos y más.</p>
    </div>

    <div class="toolbar">
        @can('create', App\Models\Producto::class)
            <a class="button" href="{{ route('productos.create') }}">
                <span aria-hidden="true">＋</span> Nuevo producto
            </a>
        @endcan

        <form class="search-form" action="{{ route('productos.index') }}" method="GET">
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Nombre o SKU"
                aria-label="Buscar por nombre o SKU"
            >
            <select name="categoria" aria-label="Filtrar por categoría">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $cat)
                    <option value="{{ $cat }}" @selected($categoria === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit">Buscar</button>

            @if ($q !== '' || $categoria !== '')
                <a href="{{ route('productos.index') }}">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>SKU</th>
                    <th>Categoría</th>
                    <th>Talla</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $producto)
                    <tr>
                        <td class="record-id">#{{ $producto->id }}</td>
                        <td>
                            <div class="person-cell">
                                <span class="person-cell__avatar" aria-hidden="true">
                                    {{ strtoupper(substr($producto->nombre, 0, 1)) }}
                                </span>
                                {{ $producto->nombre }}
                            </div>
                        </td>
                        <td><span class="sku-badge">{{ $producto->sku }}</span></td>
                        <td><span class="category-tag">{{ $producto->categoria }}</span></td>
                        <td class="{{ $producto->talla ? '' : 'data-muted' }}">{{ $producto->talla ?? '—' }}</td>
                        <td class="price-cell">${{ number_format($producto->precio, 0, ',', '.') }}</td>
                        <td>
                            <span class="stock-badge {{ $producto->stock > 0 ? 'stock-badge--in' : 'stock-badge--out' }}">
                                {{ $producto->stock > 0 ? $producto->stock . ' uds.' : 'Agotado' }}
                            </span>
                        </td>
                        <td class="actions">
                            @can('update', $producto)
                                <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                            @endcan

                            @can('delete', $producto)
                                <form
                                    action="{{ route('productos.destroy', $producto) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar este producto?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Eliminar</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <strong>{{ ($q !== '' || $categoria !== '') ? 'No encontramos coincidencias' : 'Aún no hay productos' }}</strong>
                                <span>{{ ($q !== '' || $categoria !== '') ? 'Prueba con otro nombre, SKU o categoría.' : 'Cuando registres productos, aparecerán aquí.' }}</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $productos->links() }}
    </div>
@endsection
