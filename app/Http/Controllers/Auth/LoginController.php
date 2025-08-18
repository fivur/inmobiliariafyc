<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // Si el usuario ya está autenticado, redirige al dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Si no está autenticado, muestra la vista de login
        return view('auth.login');
    }

    /**
     * Handle an incoming login request.
     */
    public function login(Request $request)
    {
        // Valida los datos del formulario
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Intenta autenticar al usuario
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Regenera la sesión para proteger contra ataques de fijación de sesión
            $request->session()->regenerate();

            return redirect()->intended('/dashboard'); // Redirige al dashboard
        }

        // Si las credenciales no son correctas, devuelve el error
        return back()->withErrors(['email' => 'Las credenciales no coinciden.']);
    }

    /**
     * Log out the user and redirect to login page.
     */
    public function logout(Request $request)
    {
        // Cierra la sesión del usuario
        Auth::logout();

        // Invalida la sesión actual para proteger contra ataques de fijación de sesión
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login'); // Redirige al formulario de login
    }
}
