@extends('layouts.public')

@section('title', 'Términos y Condiciones - Venta Directa Quindio')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h1 class="mb-4">Términos y Condiciones</h1>
                    <p class="text-muted mb-4">Última actualización: {{ date('d/m/Y') }}</p>
                    
                    <h3>1. Aceptación de los Términos</h3>
                    <p>Al acceder y utilizar el sitio web de Venta Directa Quindío, usted acepta cumplir con estos términos y condiciones.</p>
                    
                    <h3>2. Descripción del Servicio</h3>
                    <p>Venta Directa Quindío es una plataforma que facilita la conexión directa entre compradores y vendedores de propiedades inmobiliarias en la región del Quindío, Colombia.</p>
                    
                    <h3>3. Responsabilidades del Usuario</h3>
                    <ul>
                        <li>Proporcionar información veraz y actualizada</li>
                        <li>No utilizar el servicio para actividades ilegales</li>
                        <li>Respetar los derechos de otros usuarios</li>
                        <li>Mantener la confidencialidad de sus credenciales</li>
                    </ul>
                    
                    <h3>4. Propiedades y Listados</h3>
                    <p>Los usuarios son responsables de la veracidad de la información de las propiedades publicadas. Venta Directa Quindío no garantiza la exactitud de los listados.</p>
                    
                    <h3>5. Limitación de Responsabilidad</h3>
                    <p>Venta Directa Quindío actúa como intermediario y no se hace responsable por las transacciones realizadas entre usuarios.</p>
                    
                    <h3>6. Privacidad</h3>
                    <p>El manejo de datos personales se rige por nuestra <a href="{{ route('privacy') }}">Política de Privacidad</a>.</p>
                    
                    <h3>7. Modificaciones</h3>
                    <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Los cambios serán notificados a través del sitio web.</p>
                    
                    <h3>8. Contacto</h3>
                    <p>Para consultas sobre estos términos, contáctanos en: <a href="mailto:info@ventadirectaquindio.com">info@ventadirectaquindio.com</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection