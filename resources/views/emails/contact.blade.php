<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nuevo mensaje de contacto</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #495057; }
        .value { margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Nuevo mensaje de contacto</h2>
            <p>Venta Directa Quindio</p>
        </div>
        
        <div class="content">
            <div class="field">
                <div class="label">Nombre:</div>
                <div class="value">{{ $contactData['name'] }}</div>
            </div>
            
            <div class="field">
                <div class="label">Email:</div>
                <div class="value">{{ $contactData['email'] }}</div>
            </div>
            
            @if($contactData['phone'])
            <div class="field">
                <div class="label">Teléfono:</div>
                <div class="value">{{ $contactData['phone'] }}</div>
            </div>
            @endif
            
            <div class="field">
                <div class="label">Asunto:</div>
                <div class="value">{{ ucfirst($contactData['subject']) }}</div>
            </div>
            
            <div class="field">
                <div class="label">Mensaje:</div>
                <div class="value">{{ $contactData['message'] }}</div>
            </div>
            
            <hr>
            <p><small>Este mensaje fue enviado desde el formulario de contacto del sitio web.</small></p>
        </div>
    </div>
</body>
</html>