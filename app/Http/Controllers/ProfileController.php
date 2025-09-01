<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View; // Importamos View

class ProfileController extends Controller
{
    public function show(User $user)
    {
        return view('livewire.profile.show', ['user' => $user]);
    }

    // El nuevo método edit
    public function edit(Request $request): View
    {
        return view('livewire.profile.edit', [
            'user' => $request->user(),
        ]);
    }
}
