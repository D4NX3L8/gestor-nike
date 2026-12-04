@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
    <div class="page-intro">
        <span class="eyebrow">EDITAR PRODUCTO</span>
        <h1>Actualizar producto</h1>
        <p>Modifica la información y guarda los cambios.</p>
    </div>

    <div class="form-card">
        <form action="{{ route('productos.update', $producto) }}" method="POST">
            @method('PUT')

            @include('productos._form', [
                'producto' => $producto,
                'buttonText' => 'Guardar cambios',
            ])
        </form>
    </div>

    <a class="back-link" href="{{ route('productos.index') }}">
        <span aria-hidden="true">←</span> Volver al catálogo
    </a>
@endsection
