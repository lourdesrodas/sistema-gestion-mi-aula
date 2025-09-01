<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class UpdateProfileInformation extends Component
{
    use WithFileUploads;

    #[Rule(['required', 'string', 'max:255'])]
    public string $name = '';

    public $photo = null;

    #[Rule(['required', 'string', 'email', 'max:255'])]
    public string $email = '';

    #[Rule(['nullable', 'string', 'max:255'])]
    public ?string $phone = '';

    #[Rule(['nullable', 'string', 'max:255'])]
    public ?string $social_media = '';

    #[Rule(['nullable', 'string'])]
    public ?string $about_me = '';

    public array $social_media_links = [];

    public function mount(): void
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
        $this->phone = auth()->user()->phone;
        $this->social_media = auth()->user()->social_media;
        $this->about_me = auth()->user()->about_me;

        $this->social_media_links = auth()->user()->social_media_links ?? [];
    }

    public function updateProfileInformation(): void
    {
        $this->validate([
            'photo' => 'nullable|image|max:5120',
        ]);
        
        // Verifica si se ha subido una nueva foto
        if ($this->photo) {
            $path = $this->photo->store('profile-photos', 'public');
            auth()->user()->update(['profile_photo_path' => $path]);
        }

        auth()->user()->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'social_media' => $this->social_media,
            'about_me' => $this->about_me,
        ]);
        
        // Redirige a la ruta correcta del perfil público
        redirect()->route('profile.show', ['user' => auth()->user()]);

        $this->dispatch('profile-updated', 'Tu perfil ha sido actualizado.');
    }

    public function addSocialLink()
    {
        $this->social_media_links[] = '';
    }

    public function removeSocialLink($index)
    {
        unset($this->social_media_links[$index]);
        $this->social_media_links = array_values($this->social_media_links);
    }
    
    // Método para obtener la URL de la foto de perfil
    public function getProfilePhotoUrlProperty()
    {
        // Verifica si el usuario tiene una foto de perfil
        if (auth()->user()->profile_photo_path) {
            // Retorna la URL correcta de la imagen
            return Storage::url(auth()->user()->profile_photo_path);
        }
        
        // Si no hay foto, retorna una URL por defecto (puedes usar un ícono)
        return 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&color=7F9CF5&background=EBF4FF';
    }
    
    // El método render debe retornar la vista del componente
    public function render()
    {
        return view('livewire.profile.update-profile-information');
    }
}