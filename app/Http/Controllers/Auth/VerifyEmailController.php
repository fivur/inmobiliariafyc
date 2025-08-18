<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Verifica si el usuario ya tiene su correo electrónico verificado
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME . '?verified=1');
        }

        // Marca el correo electrónico del usuario como verificado
        if ($request->user()->markEmailAsVerified()) {
            // Dispara el evento de verificación
            event(new Verified($request->user()));
        }

        // Redirige al usuario a la ruta de inicio después de la verificación
        return redirect()->intended(RouteServiceProvider::HOME . '?verified=1');
    }
}
