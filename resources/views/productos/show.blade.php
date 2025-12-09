@extends('productos.layout')

@section('title', 'Detalles del Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"><i class="bi bi-eye"></i> Detalles del Producto</h3>
                <span class="badge bg-light text-dark">#{{ $producto->id }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h4 class="text-primary mb-3">
                            <i class="bi bi-box-seam"></i> {{ $producto->nombre }}
                        </h4>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">
                                    <i class="bi bi-currency-dollar"></i> Precio
                                </h6>
                                <h3 class="text-success mb-0">
                                    ${{ number_format($producto->precio, 2) }}
                                </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">
                                    <i class="bi bi-box"></i> Stock Disponible
                                </h6>
                                <h3 class="mb-0">
                                    @if($producto->stock > 10)
                                        <span class="text-success">{{ $producto->stock }}</span>
                                    @elseif($producto->stock > 0)
                                        <span class="text-warning">{{ $producto->stock }}</span>
                                    @else
                                        <span class="text-danger">{{ $producto->stock }}</span>
                                    @endif
                                    <small class="text-muted">unidades</small>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">
                                    <i class="bi bi-folder"></i> Categoría
                                </h6>
                                <h4 class="mb-0">
                                    <span class="badge bg-info">{{ $producto->categoria }}</span>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">
                            <i class="bi bi-calendar-plus"></i> Creado: {{ $producto->created_at->format('d/m/Y H:i') }}
                        </small>
                    </div>
                    <div class="col-md-6 mb-2 text-md-end">
                        <small class="text-muted">
                            <i class="bi bi-calendar-check"></i> Actualizado: {{ $producto->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al Listado
                    </a>
                    <div>
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
