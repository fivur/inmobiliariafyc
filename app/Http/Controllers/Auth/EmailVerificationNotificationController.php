<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        // Verifica si el usuario ya ha verificado su correo electrónico
        if ($request->user()->hasVerifiedEmail()) {
            // Si ya está verificado, lo redirige a la página principal
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        // Si no está verificado, envía la notificación de verificación de correo
        $request->user()->sendEmailVerificationNotification();

        // Devuelve a la página anterior con un mensaje de éxito
        return back()->with('status', 'verification-link-sent');
    }
}

