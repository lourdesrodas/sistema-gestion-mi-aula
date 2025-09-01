<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(auth()->user()->role === 'admin')
                {{ __('Dashboard del Administrador') }}
            @else
                {{ __('Dashboard del Alumno') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Foto de perfil -->
                    <img 
                        src="{{ auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&color=7F9CF5&background=EBF4FF' }}" 
                        alt="Foto de perfil" 
                        class="rounded-full h-20 w-20 object-cover mb-4"
                    />
                    @if(auth()->user()->role === 'admin')
                        {{ __("¡Bienvenido, Admin!") }}
                    @else
                        {{ __("¡Bienvenido, Alumno!") }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>