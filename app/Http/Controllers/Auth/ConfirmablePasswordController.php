<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(Request $request): RedirectResponse
    {
        // Verifica la contraseña proporcionada por el usuario
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            // Lanza una excepción si la contraseña es incorrecta
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        // Almacena el timestamp de la confirmación de la contraseña en la sesión
        $request->session()->put('auth.password_confirmed_at', time());

        // Redirige al usuario a la página de destino después de la validación
        return redirect()->intended(RouteServiceProvider::HOME);
    }
}
