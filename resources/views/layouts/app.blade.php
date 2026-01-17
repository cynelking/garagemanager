<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Garage Manager') - Laravel Garage</title>
    
    <!-- Tailwind CSS via CDN (temporaire) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Styles personnalisés */
        .btn {
            @apply px-4 py-2 rounded font-medium transition-all duration-200;
        }
        .btn-primary {
            @apply bg-blue-600 text-white hover:bg-blue-700;
        }
        .btn-secondary {
            @apply bg-green-600 text-white hover:bg-green-700;
        }
        .btn-accent {
            @apply bg-red-600 text-white hover:bg-red-700;
        }
        .btn-outline {
            @apply border border-gray-300 text-gray-700 hover:bg-gray-50;
        }
        .badge {
            @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium;
        }
        .badge-primary {
            @apply bg-blue-100 text-blue-800;
        }
        .badge-secondary {
            @apply bg-green-100 text-green-800;
        }
        .badge-accent {
            @apply bg-red-100 text-red-800;
        }
        .badge-gray {
            @apply bg-gray-100 text-gray-800;
        }
        .alert {
            @apply p-4 rounded-md border;
        }
        .alert-success {
            @apply bg-green-50 border-green-200 text-green-800;
        }
        .alert-error {
            @apply bg-red-50 border-red-200 text-red-800;
        }
        .card {
            @apply bg-white rounded-lg shadow border border-gray-200;
        }
        .card-header {
            @apply px-6 py-4 border-b border-gray-200;
        }
        .card-body {
            @apply p-6;
        }
        .form-input {
            @apply w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500;
        }
        .form-select {
            @apply w-full px-3 py-2 border border-gray-300 rounded;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-800 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <i class="fas fa-car text-xl mr-3"></i>
                    <a href="{{ url('/') }}" class="text-xl font-bold">Garage Manager</a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 {{ request()->routeIs('dashboard') ? 'text-yellow-300' : '' }}">
                        <i class="fas fa-home mr-1"></i>Dashboard
                    </a>
                    <a href="{{ route('vehicules.index') }}" class="hover:text-yellow-300 {{ request()->routeIs('vehicules*') ? 'text-yellow-300' : '' }}">
                        <i class="fas fa-car mr-1"></i>Véhicules
                    </a>
                    <a href="{{ route('techniciens.index') }}" class="hover:text-yellow-300 {{ request()->routeIs('techniciens*') ? 'text-yellow-300' : '' }}">
                        <i class="fas fa-tools mr-1"></i>Techniciens
                    </a>
                    <a href="{{ route('reparations.index') }}" class="hover:text-yellow-300 {{ request()->routeIs('reparations*') ? 'text-yellow-300' : '' }}">
                        <i class="fas fa-wrench mr-1"></i>Réparations
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="alert alert-success mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <div>{{ session('error') }}</div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Garage Manager - Projet Laravel</p>
            <p class="text-sm text-gray-400 mt-1">Développé dans le cadre du programme D-CLIC OIF</p>
        </div>
    </footer>

    <script>
        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Confirmation before delete
        document.addEventListener('submit', function(e) {
            if (e.target.matches('form[method="POST"][action*="destroy"]')) {
                if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                    e.preventDefault();
                }
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>