<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateProductoRequest;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Producto::class);

        $q = trim((string) $request->query('q', ''));
        $categoria = (string) $request->query('categoria', '');
        $categorias = ['Tenis', 'Camisas', 'Buzos', 'Pantalones', 'Accesorios'];

        $productos = Producto::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subquery) use ($q) {
                    $subquery
                        ->where('nombre', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->when(in_array($categoria, $categorias, true), fn ($query) => $query->where('categoria', $categoria))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('productos.index', compact('productos', 'q', 'categoria', 'categorias'));
    }

    public function create()
    {
        $this->authorize('create', Producto::class);

        $producto = new Producto;

        return view('productos.create', compact('producto'));
    }

    public function store(StoreUpdateProductoRequest $request)
    {
        $this->authorize('create', Producto::class);
        Producto::create($request->validated());

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $this->authorize('update', $producto);

        return view('productos.edit', compact('producto'));
    }

    public function update(StoreUpdateProductoRequest $request, Producto $producto)
    {
        $this->authorize('update', $producto);

        $producto->update($request->validated());

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $this->authorize('delete', $producto);

        $producto->delete();

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto eliminado correctamente.');
    }
}
