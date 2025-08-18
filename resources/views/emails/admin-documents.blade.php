<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Documentos - Venta Directa Quindío</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #28a745;">Venta Directa Quindío</h1>
            <p style="color: #666;">Documentos Administrativos</p>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h2 style="color: #28a745; margin-top: 0;">Estimado/a {{ $clientName }}</h2>
            
            <p>Nos complace enviarle los documentos solicitados para el proceso inmobiliario.</p>
            
            @if($message)
                <div style="background: white; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0;">
                    <strong>Mensaje personalizado:</strong><br>
                    {{ $message }}
                </div>
            @endif
            
            <h3 style="color: #333; margin-top: 25px;">Documentos adjuntos:</h3>
            <ul style="list-style: none; padding: 0;">
                @foreach($documents as $document)
                <li style="background: white; padding: 10px; margin: 5px 0; border-radius: 4px; border-left: 4px solid 
                    {{ $document->type === 'venta' ? '#007bff' : ($document->type === 'arriendo' ? '#17a2b8' : '#28a745') }};">
                    <strong>{{ $document->name }}</strong>
                    @if($document->description)
                        <br><small style="color: #666;">{{ $document->description }}</small>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
        
        <div style="background: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="color: #333; margin-top: 0;">Información de Contacto</h3>
            <p style="margin: 5px 0;"><strong>Teléfono:</strong> +57 3164088777</p>
            <p style="margin: 5px 0;"><strong>Email:</strong> gerencia@ventadirectaquindio.com</p>
            <p style="margin: 5px 0;"><strong>Ubicación:</strong> Quindío, Colombia</p>
        </div>
        
        <div style="text-align: center; color: #666; font-size: 14px; margin-top: 30px;">
            <p>Si tiene alguna pregunta sobre estos documentos, no dude en contactarnos.</p>
            <p><strong>Venta Directa Quindío</strong><br>
            Su socio de confianza en bienes raíces</p>
        </div>
    </div>
</body>
</html>