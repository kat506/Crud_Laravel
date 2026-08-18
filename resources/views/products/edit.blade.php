@extends('layouts.app')

@viewShare('title', 'Editar Producto')

@section('content')

    <!-- Navigation link back -->
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('products.index') }}" style="color: var(--text-secondary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500; font-size: 0.95rem; transition: var(--transition);" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--text-secondary)'">
            <i class="fa-solid fa-arrow-left-long"></i> Volver al Inventario
        </a>
    </div>

    <!-- Main Panel Form -->
    <div class="glass-panel" style="max-width: 800px; margin: 0 auto;">
        
        <div class="panel-header">
            <div class="panel-title">
                <i class="fa-solid fa-pen-to-square" style="color: var(--accent-teal);"></i>
                <h2>Editar Producto: {{ $product->name }}</h2>
            </div>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- Field: Name -->
                <div class="form-group" style="grid-column: span 2;">
                    <label for="name" class="form-label">Nombre del Producto <span class="required">*</span></label>
                    <div class="input-group" style="width: 100%;">
                        <i class="fa-solid fa-tag input-icon"></i>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Ej: Auriculares Bluetooth Sennheiser" value="{{ old('name', $product->name) }}" required>
                    </div>
                    @error('name')
                        <div class="form-error">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Field: Category -->
                <div class="form-group">
                    <label for="category" class="form-label">Categoría <span class="required">*</span></label>
                    <div class="input-group" style="width: 100%;">
                        <i class="fa-solid fa-folder-open input-icon"></i>
                        <input type="text" id="category" name="category" class="form-control" placeholder="Ej: Electrónica, Ropa, Hogar..." value="{{ old('category', $product->category) }}" required list="categories-list">
                        <datalist id="categories-list">
                            <option value="Electrónica">
                            <option value="Calzado">
                            <option value="Ropa">
                            <option value="Hogar y Cocina">
                            <option value="Libros">
                            <option value="Deportes">
                            <option value="Otros">
                        </datalist>
                    </div>
                    @error('category')
                        <div class="form-error">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Field: Price -->
                <div class="form-group">
                    <label for="price" class="form-label">Precio ($) <span class="required">*</span></label>
                    <div class="input-group" style="width: 100%;">
                        <i class="fa-solid fa-dollar-sign input-icon"></i>
                        <input type="number" id="price" name="price" class="form-control" placeholder="0.00" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                    </div>
                    @error('price')
                        <div class="form-error">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Field: Stock -->
                <div class="form-group" style="grid-column: span 2;">
                    <label for="stock" class="form-label">Stock <span class="required">*</span></label>
                    <div class="input-group" style="width: 100%;">
                        <i class="fa-solid fa-boxes-stacked input-icon"></i>
                        <input type="number" id="stock" name="stock" class="form-control" placeholder="Ej: 10" value="{{ old('stock', $product->stock) }}" min="0" required>
                    </div>
                    @error('stock')
                        <div class="form-error">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, var(--accent-teal) 0%, #0284c7 100%); box-shadow: 0 4px 14px 0 var(--accent-teal-glow);">
                    <i class="fa-solid fa-check"></i> Actualizar Producto
                </button>
            </div>
        </form>
    </div>

@endsection
