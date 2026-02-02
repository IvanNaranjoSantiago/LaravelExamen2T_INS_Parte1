@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Producto</h1>

    <div class="card">
        <div class="card-header">
            {{ $producto->nombre }}
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $producto->id }}</p>
            <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
            <p><strong>Precio:</strong> <span class="badge bg-success">{{ number_format($producto->precio, 2) }}€</span></p>
            <p><strong>Stock:</strong> 
                @if ($producto->stock > 0)
                    <span class="badge bg-success">{{ $producto->stock }} unidades</span>
                @else
                    <span class="badge bg-danger">Agotado</span>
                @endif
            </p>
            <p><strong>Creado:</strong> {{ $producto->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Actualizado:</strong> {{ $producto->updated_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">Editar</a>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver</a>
        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
        </form>
    </div>
</div>
@endsection
