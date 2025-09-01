<div>
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Editar Perfil') }}
    </h2>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <form wire:submit="updateProfileInformation">
                    <div>
                        <x-input-label for="photo" :value="__('Foto de Perfil')" />
                        <input type="file" wire:model="photo">
                        <x-input-error class="mt-2" :messages="$errors->get('photo')" />

                        <div class="mt-2">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="rounded-full h-20 w-20 object-cover">
                            @else
                                <img src="https://via.placeholder.com/150" alt="Foto de Perfil por defecto" class="rounded-full h-20 w-20 object-cover">
                            @endif
                        </div>

                        @if ($photo)
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Vista previa de la nueva foto:</h3>
                            <img src="{{ $photo->temporaryUrl() }}" class="rounded-full h-20 w-20 object-cover">
                        @endif
                    </div>
                    <div>
                        <x-input-label for="name" :value="__('Nombre Completo')" />
                        <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full" required autofocus autocomplete="name" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>
            
                    <div class="mt-4">
                        <x-input-label for="phone" :value="__('Teléfono')" />
                        <x-text-input wire:model="phone" id="phone" name="phone" type="text" class="mt-1 block w-full" autocomplete="phone" />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>
            
                    <div class="mt-4">
                        <x-input-label :value="__('Redes Sociales')" />
                        @foreach ($social_media_links as $index => $link)
                            <div class="flex items-center mt-2">
                                <x-text-input wire:model="social_media_links.{{ $index }}" type="text" class="block w-full" />
                                <button type="button" wire:click="removeSocialLink({{ $index }})" class="ml-2 text-red-500 hover:text-red-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                        <button type="button" wire:click="addSocialLink" class="mt-2 text-indigo-600 hover:text-indigo-900">
                            {{ __('Agregar otra Red Social') }}
                        </button>
                        <x-input-error class="mt-2" :messages="$errors->get('social_media_links')" />
                    </div>
                    
                    <div class="mt-4">
                        <x-input-label for="about_me" :value="__('Sobre mí')" />
                        <textarea wire:model="about_me" id="about_me" name="about_me" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('about_me')" />
                    </div>
            
                    <div class="flex items-center gap-4 mt-4">
                        <x-primary-button>{{ __('Guardar') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
