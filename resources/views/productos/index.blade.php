@extends('productos.layout')

@section('title', 'Gestión de Productos')

@section('content')
<div class="row">
    <!-- Formulario de Ingreso -->
    <div class="col-lg-4 mb-4">
        <div class="card sticky-top" style="top: 2rem;">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Nuevo Producto</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-exclamation-triangle"></i> Errores:</strong>
                        <ul class="mb-0 mt-2 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('productos.store') }}" method="POST" id="formProducto">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">
                            <i class="bi bi-tag"></i> Nombre
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre') }}" 
                               required
                               placeholder="Ej: Laptop Dell">
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">
                            <i class="bi bi-currency-dollar"></i> Precio
                        </label>
                        <input type="number" 
                               class="form-control @error('precio') is-invalid @enderror" 
                               id="precio" 
                               name="precio" 
                               value="{{ old('precio') }}" 
                               step="0.01" 
                               min="0"
                               required
                               placeholder="0.00">
                        @error('precio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">
                            <i class="bi bi-box"></i> Stock
                        </label>
                        <input type="number" 
                               class="form-control @error('stock') is-invalid @enderror" 
                               id="stock" 
                               name="stock" 
                               value="{{ old('stock') }}" 
                               min="0"
                               required
                               placeholder="0">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="categoria" class="form-label">
                            <i class="bi bi-folder"></i> Categoría
                        </label>
                        <input type="text" 
                               class="form-control @error('categoria') is-invalid @enderror" 
                               id="categoria" 
                               name="categoria" 
                               value="{{ old('categoria') }}" 
                               required
                               placeholder="Ej: Electrónica">
                        @error('categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Producto
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Limpiar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Listado de Productos -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-list-ul"></i> Listado de Productos</h4>
                <div>
                    <a href="{{ route('productos.stock-alto') }}" class="btn btn-sm btn-success me-2">
                        <i class="bi bi-graph-up-arrow"></i> Stock Alto
                    </a>
                    <a href="{{ route('productos.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                        <i class="bi bi-list"></i> Todos
                    </a>
                    <span class="badge bg-light text-dark">
                        Total: {{ $productos->total() }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($productos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">ID</th>
                                    <th>Nombre</th>
                                    <th width="100">Precio</th>
                                    <th width="80">Stock</th>
                                    <th width="120">Categoría</th>
                                    <th width="140" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productos as $producto)
                                    <tr>
                                        <td><strong>#{{ $producto->id }}</strong></td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td><span class="badge bg-success">${{ number_format($producto->precio, 2) }}</span></td>
                                        <td>
                                            @if($producto->stock > 10)
                                                <span class="badge bg-success">{{ $producto->stock }}</span>
                                            @elseif($producto->stock > 0)
                                                <span class="badge bg-warning text-dark">{{ $producto->stock }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $producto->stock }}</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-info">{{ $producto->categoria }}</span></td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('productos.show', $producto) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('productos.edit', $producto) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('productos.destroy', $producto) }}" 
                                                      method="POST" 
                                                      class="d-inline" 
                                                      onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger" 
                                                            title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $productos->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mt-3">No hay productos registrados.</p>
                        <p class="text-muted">Usa el formulario de la izquierda para crear tu primer producto.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Limpiar formulario después de submit exitoso
    @if(session('success'))
        document.getElementById('formProducto').reset();
    @endif
</script>
@endsection
