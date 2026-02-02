@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Producto</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error en la validación:</strong>
            <ul style="margin-top: 0.5rem; margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.update', $producto->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nombre">Nombre del Producto <span class="required">*</span></label>
            <input type="text" class="@error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ $producto->nombre }}" placeholder="Ej: Laptop Dell" required>
            @error('nombre')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="precio">Precio <span class="required">*</span></label>
            <div class="input-group">
                <span class="input-group-text">€</span>
                <input type="number" step="0.01" class="@error('precio') is-invalid @enderror" id="precio" name="precio" value="{{ $producto->precio }}" placeholder="0.00" required>
            </div>
            @error('precio')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stock <span class="required">*</span></label>
            <input type="number" class="@error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ $producto->stock }}" placeholder="0" required>
            @error('stock')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Actualizar Producto</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
