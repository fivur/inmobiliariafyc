<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Enlace a la página de inicio -->
                <a href="{{ route('home') }}" class="text-lg font-semibold">Inicio</a>
            </div>

            <div class="hidden sm:flex sm:items-center">
                <!-- Verifica si el usuario está autenticado -->
                @auth
                    <!-- Mostrar menú para el admin si tiene el rol adecuado -->
                    @if(Auth::user()->role == 'admin') <!-- Asegúrate de tener un campo "role" en tu modelo User -->
                        <a href="{{ route('admin.properties.index') }}" class="text-sm text-gray-700 underline">Propiedades</a>
                        <a href="{{ route('admin.properties.create') }}" class="ml-4 text-sm text-gray-700 underline">Agregar Propiedad</a>
                        <a href="{{ route('admin.dashboard') }}" class="ml-4 text-sm text-gray-700 underline">Dashboard</a>
                    @else
                        <!-- Opciones para usuarios no administradores (si existe un rol de usuario común) -->
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @endif
                    <!-- Opción de Cerrar Sesión -->
                    <form action="{{ route('logout') }}" method="POST" class="ml-4 inline">
                        @csrf
                        <button type="submit" class="text-sm text-gray-700 underline">Cerrar Sesión</button>
                    </form>
                @else
                    <!-- Enlaces de login y registro para los no autenticados -->
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a>
                    <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
