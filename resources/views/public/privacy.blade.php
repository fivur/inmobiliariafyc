@extends('layouts.public')

@section('title', 'Política de Privacidad - Venta Directa Quindio')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h1 class="mb-4">Política de Privacidad</h1>
                    <p class="text-muted mb-4">Última actualización: {{ date('d/m/Y') }}</p>
                    
                    <h3>1. Información que Recopilamos</h3>
                    <p>Recopilamos información que usted nos proporciona directamente:</p>
                    <ul>
                        <li>Datos de contacto (nombre, email, teléfono)</li>
                        <li>Información de propiedades</li>
                        <li>Preferencias de búsqueda</li>
                        <li>Comunicaciones con nosotros</li>
                    </ul>
                    
                    <h3>2. Cómo Utilizamos su Información</h3>
                    <ul>
                        <li>Facilitar la conexión entre compradores y vendedores</li>
                        <li>Mejorar nuestros servicios</li>
                        <li>Enviar comunicaciones relevantes</li>
                        <li>Cumplir con obligaciones legales</li>
                    </ul>
                    
                    <h3>3. Compartir Información</h3>
                    <p>No vendemos ni alquilamos su información personal. Solo compartimos datos cuando:</p>
                    <ul>
                        <li>Es necesario para completar una transacción</li>
                        <li>Tenemos su consentimiento explícito</li>
                        <li>Es requerido por ley</li>
                    </ul>
                    
                    <h3>4. Seguridad de Datos</h3>
                    <p>Implementamos medidas de seguridad técnicas y organizativas para proteger su información personal.</p>
                    
                    <h3>5. Sus Derechos</h3>
                    <p>Usted tiene derecho a:</p>
                    <ul>
                        <li>Acceder a su información personal</li>
                        <li>Corregir datos inexactos</li>
                        <li>Solicitar la eliminación de sus datos</li>
                        <li>Oponerse al procesamiento</li>
                    </ul>
                    
                    <h3>6. Cookies</h3>
                    <p>Utilizamos cookies para mejorar la experiencia del usuario y analizar el tráfico del sitio web.</p>
                    
                    <h3>7. Contacto</h3>
                    <p>Para consultas sobre privacidad, contáctanos en: <a href="mailto:privacidad@ventadirectaquindio.com">privacidad@ventadirectaquindio.com</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection