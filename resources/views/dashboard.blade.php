<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Configuraciones del Sitio -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-blue-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-blue-800 mb-4">
                        <i class="fas fa-cogs mr-2"></i>Configuraciones del Sitio
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="/admin/settings/calculator" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-6 px-4 rounded-lg text-center transition duration-200 block">
                            <i class="fas fa-calculator text-3xl block mb-3"></i>
                            <div class="font-semibold text-lg">Calculadora</div>
                            <div class="text-sm opacity-90">Configurar calculadora notarial</div>
                        </a>
                        <a href="/admin/settings/watermark" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-6 px-4 rounded-lg text-center transition duration-200 block">
                            <i class="fas fa-image text-3xl block mb-3"></i>
                            <div class="font-semibold text-lg">Marca de Agua</div>
                            <div class="text-sm opacity-90">Gestionar marcas de agua</div>
                        </a>
                        <a href="/admin/settings/banners" class="bg-green-500 hover:bg-green-600 text-white font-bold py-6 px-4 rounded-lg text-center transition duration-200 block">
                            <i class="fas fa-images text-3xl block mb-3"></i>
                            <div class="font-semibold text-lg">Banners</div>
                            <div class="text-sm opacity-90">Cambiar banners principales</div>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __('You\'re logged in!') }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
