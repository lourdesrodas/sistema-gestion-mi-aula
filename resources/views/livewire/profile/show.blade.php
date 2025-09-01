<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Perfil de ') . $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center mb-4">
                        <img src="{{ Storage::url($user->profile_photo_path) }}" alt="Foto de perfil de {{ $user->name }}"class="rounded-full h-20 w-20 object-cover">
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>

 <!-- Bloque que verifica si el usuario tiene un número de teléfono -->
    @if($user->phone)
    <!-- Contenedor flex para alinear el número y el ícono a la izquierda -->
    <div class="flex items-center space-x-3 text-gray-700">
        <h3 class="font-semibold text-lg text-gray-800 leading-tight">Whatsapp:</h3>
        <!-- El número de teléfono se muestra como texto simple, obtenido de la variable de usuario -->
        <span class="text-lg font-medium tracking-wide">{{ $user->phone }}</span>
        
        <!-- El ícono de WhatsApp que contiene el enlace -->
        <a id="whatsapp-icon-link" href="#" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp text-green-500 hover:text-green-600 transition-colors duration-200 text-3xl"></i>
        </a>
    </div>
    
    @else
    <p class="text-gray-500 mt-6 text-sm">
        Número de teléfono no disponible.
    </p>
    @endif
                    

        @php
         // Decodifica la cadena JSON del campo social_media si existe
            $social_links = json_decode($user->social_media, true);
        @endphp

        @if ($social_links && is_array($social_links))
            <div class="mt-4">
                <h3 class="font-semibold text-lg text-gray-800 leading-tight">Redes Sociales:</h3>
                <div class="space-y-1">
                    @foreach ($social_links as $link)
                        @if ($link)
                            @php
                                // Asegura que la URL comience con http:// o https://
                                $url = $link;
                                if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
                                    $url = 'https://' . $url;
                                }
                            @endphp
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="text-blue-500 hover:underline block">
                                {{ $link }}
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <p class="font-semibold text-gray-700">Sobre mí:</p>
                        <p class="mt-1 text-gray-900">{{ $user->about_me ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<!-- Incluye el script al final del cuerpo de tu HTML -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const whatsappLink = document.getElementById('whatsapp-icon-link');
        
        // Verifica si el enlace existe
        if (whatsappLink) {
            // Se asume que $user->phone existe y es el formato correcto (sin caracteres especiales)
            // Se debe sanitizar el número de teléfono, si es necesario.
            const phoneNumber = "{{ preg_replace('/[^0-9]/', '', $user->phone) }}";
            
            const defaultMessage = encodeURIComponent('Hola, me gustaría obtener más información.');
            const whatsappUrl = `https://api.whatsapp.com/send/?phone=${phoneNumber}&text=${defaultMessage}`;
            
            whatsappLink.href = whatsappUrl;
        } else {
            console.error("El elemento con ID 'whatsapp-icon-link' no se encontró.");
        }
    });
</script>