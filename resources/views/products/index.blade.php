@extends('layouts.app')

@viewShare('title', 'Listado de Productos')

@section('content')

    <!-- Metrics Cards Grid -->
    <div class="metrics-grid">
        <!-- Metric 1: Total Products -->
        <div class="metric-card">
            <div class="metric-icon">
                <i class="fa-solid fa-box"></i>
            </div>
            <div class="metric-info">
                <h3>Total Productos</h3>
                <div class="metric-value">{{ $totalProducts }}</div>
            </div>
        </div>

        <!-- Metric 2: Total Inventory Value -->
        <div class="metric-card metrics-value">
            <div class="metric-icon">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
            <div class="metric-info">
                <h3>Valor Inventario</h3>
                <div class="metric-value">${{ number_format($totalStockValue, 2) }}</div>
            </div>
        </div>

        <!-- Metric 3: Average Price -->
        <div class="metric-card metrics-stock">
            <div class="metric-icon">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div class="metric-info">
                <h3>Precio Promedio</h3>
                <div class="metric-value">${{ number_format($averagePrice, 2) }}</div>
            </div>
        </div>

        <!-- Metric 4: Low Stock Warnings -->
        <div class="metric-card metrics-warning">
            <div class="metric-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="metric-info">
                <h3>Stock Crítico (&lt;5)</h3>
                <div class="metric-value">{{ $lowStockCount }}</div>
            </div>
        </div>
    </div>

    <!-- Main Panel -->
    <div class="glass-panel">
        
        <!-- Controls Header -->
        <div class="panel-header">
            <div class="panel-title">
                <i class="fa-solid fa-list-check"></i>
                <h2>Catálogo de Productos</h2>
            </div>
            
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Nuevo Producto
            </a>
        </div>

        <!-- Search & Filter Controls -->
        <div class="panel-header">
            <form action="{{ route('products.index') }}" method="GET" class="controls-bar">
                <div class="search-form">
                    <div class="input-group">
                        <i class="fa-solid fa-magnifying-glass input-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre..." value="{{ request('search') }}">
                    </div>
                </div>
                
                <div>
                    <select name="category" class="select-control" onchange="this.form.submit()">
                        <option value="">Todas las Categorías</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                
                @if (request('search') || request('category'))
                    <div>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="fa-solid fa-rotate-left"></i> Limpiar
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Products Table -->
        <div class="table-responsive">
            @if ($products->count() > 0)
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="product-name-cell">{{ $product->name }}</td>
                                <td>
                                    <span class="badge-category">{{ $product->category }}</span>
                                </td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->stock }} unidades</td>
                                <td>
                                    @if ($product->stock == 0)
                                        <span class="stock-pill out-of-stock">
                                            <span class="stock-indicator"></span> Agotado
                                        </span>
                                    @elseif ($product->stock < 5)
                                        <span class="stock-pill low-stock">
                                            <span class="stock-indicator"></span> Stock Bajo
                                        </span>
                                    @else
                                        <span class="stock-pill in-stock">
                                            <span class="stock-indicator"></span> Disponible
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="{{ route('products.edit', $product->id) }}" class="action-btn edit-btn" title="Editar Producto">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                        
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="delete-form" style="display:inline;" onsubmit="return confirmDelete(event, '{{ $product->name }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn" title="Eliminar Producto" style="border:none; cursor:pointer;">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-folder-open"></i>
                    <h3>No se encontraron productos</h3>
                    <p>Intenta realizar otra búsqueda o agrega un nuevo producto al inventario.</p>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function confirmDelete(event, productName) {
        event.preventDefault();
        
        // Simple elegant JS confirmation prompt
        const confirmation = confirm(`¿Estás seguro de que deseas eliminar el producto "${productName}"? Esta acción no se puede deshacer.`);
        if (confirmation) {
            event.target.submit();
        }
        return false;
    }
</script>
@endsection
