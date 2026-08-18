<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Control de Inventario') - CRUD Productos</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <div class="header-container">
            <a href="{{ route('products.index') }}" class="logo">
                <i class="fa-solid fa-boxes-stacked"></i> StockMaster <span class="logo-tag">Pro</span>
            </a>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-house"></i> Inicio
                </a>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="container fade-in">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success" id="success-alert">
                <i class="fa-solid fa-circle-check"></i>
                <div>
                    {{ session('success') }}
                </div>
            </div>
            <script>
                // Auto hide alert after 4 seconds
                setTimeout(function() {
                    const alert = document.getElementById('success-alert');
                    if (alert) {
                        alert.style.transition = 'opacity 0.5s ease';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    }
                }, 4000);
            </script>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container-footer">
            <p>&copy; {{ date('Y') }} StockMaster Pro. Desarrollado en Laravel & CSS Vanilla.</p>
        </div>
    </footer>

    <!-- Custom page scripts -->
    @yield('scripts')
</body>
</html>
