<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha Técnica - {{ $property->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #28a745;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 10px;
        }
        .company-info {
            font-size: 12px;
            color: #666;
        }
        .property-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 20px 0;
            text-align: center;
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 5px solid #28a745;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-row {
            margin-bottom: 8px;
            overflow: hidden;
        }
        .info-label {
            font-weight: bold;
            color: #28a745;
            float: left;
            width: 40%;
            padding-right: 10px;
        }
        .info-value {
            float: left;
            width: 60%;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #28a745;
            border-bottom: 2px solid #28a745;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .description {
            text-align: justify;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            margin: 15px 0;
        }
        .price-highlight {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            background-color: #e8f5e8;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #28a745;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .contact-info {
            background-color: #28a745;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .contact-info h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .disclaimer {
            font-size: 10px;
            color: #999;
            text-align: center;
            margin-top: 20px;
            font-style: italic;
        }
        .images-section {
            margin: 25px 0;
        }
        .images-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        .images-row {
            display: table-row;
        }
        .image-cell {
            display: table-cell;
            width: 50%;
            padding: 5px;
            text-align: center;
            vertical-align: top;
        }
        .property-image {
            width: 100%;
            max-width: 200px;
            height: 150px;
            object-fit: cover;
            border: 2px solid #28a745;
            border-radius: 5px;
        }
        .no-image {
            width: 200px;
            height: 150px;
            background-color: #f8f9fa;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 12px;
            border-radius: 5px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="text-align: center; margin-bottom: 15px;">
            <img src="{{ public_path('images/logo.png.png') }}" alt="Logo Venta Directa Quindío" style="width: 80px; height: auto; max-height: 80px; display: block; margin: 0 auto 10px auto;">
            <div class="logo">COBRANZAS E INMOBILIARIA S.A.S</div>
            <div style="font-size: 14px; color: #666; margin-top: 5px;">Ficha Técnica de Propiedad</div>
        </div>
        <div class="company-info">
            Tu socio de confianza para encontrar el hogar perfecto<br>
            Teléfono: +57 316 408 8777 | Email: info@ventadirectaquindio.com
        </div>
    </div>

    <div class="property-title">
        FICHA TÉCNICA DE PROPIEDAD
    </div>

    <div class="section">
        <div class="section-title">INFORMACIÓN GENERAL</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Código:</div>
                <div class="info-value">VDQ-{{ str_pad($property->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Título:</div>
                <div class="info-value">{{ $property->title }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tipo:</div>
                <div class="info-value">{{ ucfirst($property->type) }}</div>
            </div>
            @if($showAddress)
            <div class="info-row">
                <div class="info-label">Ubicación:</div>
                <div class="info-value">{{ $property->location }}</div>
            </div>
            @else
            <div class="info-row">
                <div class="info-label">Sector:</div>
                <div class="info-value">{{ $property->location }} (Dirección exacta disponible previa cita)</div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">Fecha de consulta:</div>
                <div class="info-value">{{ $date }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">CARACTERÍSTICAS PRINCIPALES</div>
        <div style="font-size: 12px;">
            <div style="float: left; width: 48%; margin-right: 2%;">
                @if($property->bedrooms)
                <div class="info-row">
                    <div class="info-label">Habitaciones:</div>
                    <div class="info-value">{{ $property->bedrooms }}</div>
                </div>
                @endif
                @if($property->bathrooms)
                <div class="info-row">
                    <div class="info-label">Baños:</div>
                    <div class="info-value">{{ $property->bathrooms }}</div>
                </div>
                @endif
                @if($property->area)
                <div class="info-row">
                    <div class="info-label">Área construida:</div>
                    <div class="info-value">{{ $property->area }} m²</div>
                </div>
                @endif
                @if($property->lot_area)
                <div class="info-row">
                    <div class="info-label">Área del lote:</div>
                    <div class="info-value">{{ $property->lot_area }} m²</div>
                </div>
                @endif
                @if($property->total_area)
                <div class="info-row">
                    <div class="info-label">Área total:</div>
                    <div class="info-value">{{ $property->total_area }} m²</div>
                </div>
                @endif
                @if($property->neighborhood)
                <div class="info-row">
                    <div class="info-label">Barrio:</div>
                    <div class="info-value">{{ $property->neighborhood }}</div>
                </div>
                @endif
                @if($property->stratum)
                <div class="info-row">
                    <div class="info-label">Estrato:</div>
                    <div class="info-value">{{ $property->stratum }}</div>
                </div>
                @endif
            </div>
            
            <div style="float: right; width: 48%;">
                @if($property->construction_year)
                <div class="info-row">
                    <div class="info-label">Año construcción:</div>
                    <div class="info-value">{{ $property->construction_year }}</div>
                </div>
                @endif
                @if($property->floor_type)
                <div class="info-row">
                    <div class="info-label">Tipo de pisos:</div>
                    <div class="info-value">{{ ucfirst($property->floor_type) }}</div>
                </div>
                @endif
                @if($property->road_type)
                <div class="info-row">
                    <div class="info-label">Sobre vía:</div>
                    <div class="info-value">{{ str_replace('_', ' ', ucfirst($property->road_type)) }}</div>
                </div>
                @endif
                @if($property->corner_or_middle)
                <div class="info-row">
                    <div class="info-label">Ubicación:</div>
                    <div class="info-value">{{ ucfirst($property->corner_or_middle) }}</div>
                </div>
                @endif
                @if($property->admin_fee)
                <div class="info-row">
                    <div class="info-label">Administración:</div>
                    <div class="info-value">${{ number_format($property->admin_fee, 0, ',', '.') }}</div>
                </div>
                @endif
                @if($property->taxes)
                <div class="info-row">
                    <div class="info-label">Impuestos anuales:</div>
                    <div class="info-value">${{ number_format($property->taxes, 0, ',', '.') }}</div>
                </div>
                @endif
            </div>
            
            <div style="clear: both;"></div>
        </div>
    </div>
    
    @php
        $features = [];
        if($property->living_dining_room) $features[] = 'Sala y comedor';
        if($property->laundry_area) $features[] = 'Zona de lavado';
        if($property->water_heater) $features[] = 'Calentador';
        if($property->with_store) $features[] = 'Con local';
        if($property->parking) $features[] = 'Parqueadero';
        if($property->balconies) $features[] = 'Balcón';
        if($property->terraces) $features[] = 'Terraza';
        if($property->gardens) $features[] = 'Patio/Jardín';
        if($property->swimming_pools) $features[] = 'Piscina';
        if($property->gym) $features[] = 'Gimnasio';
        if($property->elevator) $features[] = 'Ascensor';
        if($property->security) $features[] = 'Portería/Seguridad';
        if($property->furnished) $features[] = 'Amoblado';
        if($property->pets_allowed) $features[] = 'Permite mascotas';
        if($property->for_remodeling) $features[] = 'Para remodelar';
        if($property->has_well) $features[] = 'Pozo';
        if($property->in_perimeter) $features[] = 'En perímetro urbano';
    @endphp
    
    @if(count($features) > 0)
    <div class="section">
        <div class="section-title">CARACTERÍSTICAS ADICIONALES</div>
        <div style="font-size: 12px; line-height: 1.6;">
            {{ implode(' • ', $features) }}
        </div>
    </div>
    @endif
    
    @if($property->type == 'lote' || $property->type == 'finca')
    <div class="section">
        <div class="section-title">INFORMACIÓN RURAL</div>
        <div style="font-size: 12px;">
            <div style="float: left; width: 48%; margin-right: 2%;">
                @if($property->topography)
                <strong>Topografía:</strong> {{ ucfirst($property->topography) }}<br>
                @endif
                @if($property->climate)
                <strong>Clima:</strong> {{ ucfirst($property->climate) }}<br>
                @endif
                @if($property->zone)
                <strong>Zona:</strong> {{ ucfirst($property->zone) }}<br>
                @endif
                @if($property->enclosed_in)
                <strong>Encerrado en:</strong> {{ $property->enclosed_in }}<br>
                @endif
            </div>
            
            <div style="float: right; width: 48%;">
                @if($property->suitable_crops)
                <strong>Apto para cultivos:</strong> {{ $property->suitable_crops }}<br>
                @endif
                @if($property->accepts_fund)
                <strong>Acepta fondo:</strong> {{ $property->accepts_fund }}<br>
                @endif
                @if($property->access_roads)
                <strong>Vías de acceso:</strong> {{ $property->access_roads }}<br>
                @endif
            </div>
            
            <div style="clear: both;"></div>
        </div>
    </div>
    @endif

    @if($property->description)
    <div class="section">
        <div class="section-title">DESCRIPCIÓN</div>
        <div class="description">
            {{ $property->description }}
        </div>
    </div>
    @endif

    <div class="section images-section">
        <div class="section-title">GALERÍA DE IMÁGENES</div>
        @php
            $images = $property->images ?? [];
            $maxImages = 4;
        @endphp
        
        <div style="text-align: center;">
            @for($i = 0; $i < $maxImages; $i++)
                @if($i % 2 == 0)
                    <div style="margin-bottom: 10px;">
                @endif
                
                <div style="display: inline-block; width: 45%; margin: 0 2.5%; vertical-align: top;">
                    @if(isset($images[$i]))
                        <img src="{{ public_path('storage/' . $images[$i]) }}" alt="Imagen {{ $i + 1 }}" style="width: 100%; max-width: 180px; height: 120px; object-fit: cover; border: 1px solid #28a745;">
                    @else
                        <div style="width: 180px; height: 120px; background-color: #f8f9fa; border: 1px dashed #ccc; line-height: 120px; text-align: center; font-size: 10px; color: #666; margin: 0 auto;">Sin imagen</div>
                    @endif
                </div>
                
                @if($i % 2 == 1 || $i == $maxImages - 1)
                    </div>
                @endif
            @endfor
        </div>
    </div>

    <div class="price-highlight">
        PRECIO: ${{ number_format($property->price, 0, ',', '.') }} COP
    </div>

    <div class="contact-info">
        <h3>INFORMACIÓN DE CONTACTO</h3>
        <strong>Cobranzas e Inmobiliaria s.a.s</strong><br>
        📱 Teléfono: +57 316 408 8777<br>
        📧 Email: info@ventadirectaquindio.com<br>
        🌐 Servicios jurídicos especializados disponibles
    </div>

    <div class="footer">
        <strong>COBRANZAS E INMOBILIARIA S.A.S</strong><br>
        Tu confianza es nuestra prioridad<br>
        Asesoría legal y jurídica especializada
    </div>

    <div class="disclaimer">
        Esta ficha técnica es válida por 30 días desde la fecha de emisión. Los precios y condiciones están sujetos a cambios sin previo aviso.
        @if(!$showAddress)
        La dirección exacta se proporciona únicamente a clientes interesados previa cita programada.
        @endif
        Documento generado automáticamente el {{ now()->format('d/m/Y H:i') }}.
    </div>
</body>
</html>