@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h1>Gestión de Productos INS</h1>
        </div>
        <div class="col-md-4">
            <a href="{{ route('productos.create') }}" class="btn btn-success">Nuevo Producto</a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <strong>{{ $message }}</strong>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="alert alert-danger">
            <strong>Error: </strong>{{ $message }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
            <tr>
                <td><strong>{{ $producto->id }}</strong></td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ number_format($producto->precio, 2) }}€</td>
                <td>
                    @if ($producto->stock > 0)
                        <span class="badge bg-success">{{ $producto->stock }} unidades</span>
                    @else
                        <span class="badge bg-danger">Agotado</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(count($productos) == 0)
        <div class="alert alert-info text-center mt-4">
            <p>No hay productos registrados.</p>
            <a href="{{ route('productos.create') }}" class="btn btn-success">Crear el primer producto</a>
        </div>
    @endif
</div>
@endsection
