<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - Cobranzas e Inmobiliaria s.a.s v2.0</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- CSS Reset básico -->
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
        </style>
        
        <!-- Scripts -->
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
        
        <!-- Custom CSS for green buttons and modern login -->
        <style>
            .bg-indigo-600, .bg-indigo-500 {
                background-color: #28a745 !important;
            }
            .bg-indigo-600:hover, .bg-indigo-500:hover {
                background-color: #218838 !important;
            }
            .focus\:ring-indigo-500:focus {
                --tw-ring-color: rgba(40, 167, 69, 0.5) !important;
            }
            .text-indigo-600 {
                color: #28a745 !important;
            }
            .text-indigo-600:hover {
                color: #218838 !important;
            }
            .border-indigo-500 {
                border-color: #28a745 !important;
            }
            
            /* Modern login design */
            body {
                background: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat !important;
                min-height: 100vh !important;
            }
            
            .min-h-screen {
                background: transparent !important;
            }
            
            .login-container {
                backdrop-filter: blur(15px);
                background: rgba(255, 255, 255, 0.9);
                border-radius: 20px;
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
                border: 1px solid rgba(255, 255, 255, 0.3);
                position: relative;
                z-index: 3;
                max-width: 400px;
                width: 100%;
            }
            
            .logo-container img {
                max-width: 60px;
                height: auto;
            }
            
            .login-title {
                font-size: 1.1rem;
                color: #28a745;
                font-weight: 600;
            }
            
            /* Centrar labels y mejorar espaciado */
            label {
                text-align: center;
                display: block;
                font-weight: 600;
                color: #374151;
                margin-bottom: 8px;
            }
            
            input[type="email"], input[type="password"] {
                width: 100%;
                text-align: center;
                border-radius: 8px;
                border: 2px solid #e5e7eb;
                padding: 12px;
                transition: all 0.3s ease;
                margin: 0 auto;
                display: block;
            }
            
            input[type="email"]:focus, input[type="password"]:focus {
                border-color: #28a745;
                box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
                text-align: center;
                outline: none;
            }
            
            .checkbox-container {
                text-align: center;
            }
            
            /* Mejorar botones */
            button[type="submit"] {
                width: 100%;
                border-radius: 8px;
                padding: 10px 20px;
                font-weight: 600;
                font-size: 16px;
                background-color: #28a745 !important;
                color: white !important;
                border: none;
                cursor: pointer;
                transition: all 0.3s ease;
                margin: 0 auto;
                display: block;
            }
            
            button[type="submit"]:hover {
                background-color: #218838 !important;
            }
            
            /* Mejorar enlaces */
            a {
                text-align: center;
                display: block;
                margin: 10px auto;
                color: #28a745;
                text-decoration: none;
            }
            
            a:hover {
                color: #218838;
                text-decoration: underline;
            }
            
            /* Centrar elementos del formulario */
            form > div {
                text-align: center;
                margin-bottom: 1rem;
            }
            
            label {
                display: block;
                text-align: center;
                margin-bottom: 0.5rem;
                font-weight: 600;
                color: #374151;
            }
            
            /* Estilos para la frase motivacional */
            .quote-text {
                font-family: 'Georgia', serif;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
                animation: fadeInUp 1s ease-out;
            }
            
            .quote-author {
                font-family: 'Georgia', serif;
                text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
                animation: fadeInUp 1.5s ease-out;
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Responsive */
            @media (max-width: 1024px) {
                .quote-section {
                    display: none !important;
                }
                body > div {
                    justify-content: center !important;
                }
            }
            
            @media (max-width: 640px) {
                .login-container {
                    max-width: 350px;
                    margin: 0 20px;
                }
            }
        </style>
    </head>
    <body style="background: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; min-height: 100vh; margin: 0; padding: 0; font-family: sans-serif;">
        <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
            <!-- Frase motivacional a la izquierda -->
            <div style="flex: 1; display: flex; align-items: center; justify-content: flex-start; padding-left: 3rem;" class="quote-section">
                <div style="text-align: left;">
                    <h1 style="font-size: 3rem; font-weight: bold; color: white; margin-bottom: 1rem; line-height: 1.2; font-family: Georgia, serif; text-shadow: 2px 2px 4px rgba(0,0,0,0.7);">
                        "El éxito en ventas<br>comienza con la<br><span style="color: #90EE90;">confianza</span>"
                    </h1>
                    <p style="font-size: 1.25rem; color: white; opacity: 0.9; font-family: Georgia, serif; text-shadow: 1px 1px 2px rgba(0,0,0,0.7);">
                        - Cobranzas e Inmobiliaria s.a.s
                    </p>
                </div>
            </div>
            
            <!-- Contenedor de login centrado -->
            <div style="flex: 1; display: flex; justify-content: center; align-items: center; padding-right: 2rem;">
                <div style="width: 100%; max-width: 400px; margin: 0 auto;">
                    <div class="login-container" style="padding: 2rem; margin: 0 auto;">
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <a href="/">
                                <x-application-logo style="max-width: 60px; height: auto; margin: 0 auto; display: block;" />
                            </a>
                            <h2 style="margin-top: 0.75rem; font-size: 1.1rem; color: #28a745; font-weight: 600;">Cobranzas e Inmobiliaria s.a.s</h2>
                            <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.25rem;">Panel de Administración</p>
                        </div>
                        
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
