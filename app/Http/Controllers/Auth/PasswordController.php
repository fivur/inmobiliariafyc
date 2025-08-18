<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request): RedirectResponse
    {
        // Valida los datos del formulario con el uso de un "bag" para el manejo de errores específicos
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        // Actualiza la contraseña del usuario con la nueva contraseña validada
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Redirige al usuario con un mensaje de éxito
        return back()->with('status', 'password-updated');
    }
}
