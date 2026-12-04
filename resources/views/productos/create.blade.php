@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
    <div class="page-intro">
        <span class="eyebrow">NUEVO PRODUCTO</span>
        <h1>Agregar producto</h1>
        <p>Registra una nueva pieza en la colección.</p>
    </div>

    <div class="form-card">
        <form action="{{ route('productos.store') }}" method="POST">
            @include('productos._form', [
                'producto' => $producto,
                'buttonText' => 'Guardar producto',
            ])
        </form>
    </div>

    <a class="back-link" href="{{ route('productos.index') }}">
        <span aria-hidden="true">←</span> Volver al catálogo
    </a>
@endsection
