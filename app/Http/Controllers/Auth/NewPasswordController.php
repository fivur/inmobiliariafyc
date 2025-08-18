<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Show the password reset view.
     */
    public function create(Request $request): View
    {
        // Muestra la vista de restablecimiento de contraseña, pasando el request actual
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle the password reset request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Valida los datos del formulario
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Intenta restablecer la contraseña del usuario
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                // Si la contraseña se restablece con éxito, se actualiza el modelo de usuario
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60), // Regenera un nuevo token de recordatorio
                ])->save();

                // Se dispara el evento de restablecimiento de contraseña
                event(new PasswordReset($user));
            }
        );

        // Si el restablecimiento fue exitoso, redirige al login
        // Si hay un error, redirige al formulario de restablecimiento con el mensaje de error
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}
