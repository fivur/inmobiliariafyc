@extends('layouts.admin')

@section('title', 'Nueva Propiedad')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Nueva Propiedad</h1>
    <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data">
            @csrf
            
            <!-- Datos del Propietario -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-user-lock me-2"></i>Datos del Propietario (Confidencial)</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Información confidencial:</strong> Estos datos solo serán visibles en "Base de Datos de Propiedades" y no se mostrarán en la publicación pública.
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombres y Apellidos *</label>
                            <input type="text" class="form-control @error('owner_name') is-invalid @enderror" name="owner_name" value="{{ old('owner_name') }}" required>
                            @error('owner_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cédula *</label>
                            <input type="text" class="form-control @error('owner_id_number') is-invalid @enderror" name="owner_id_number" value="{{ old('owner_id_number') }}" required>
                            @error('owner_id_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Dirección de Residencia del Propietario *</label>
                            <textarea class="form-control @error('owner_address') is-invalid @enderror" name="owner_address" rows="2" required>{{ old('owner_address') }}</textarea>
                            @error('owner_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Teléfonos *</label>
                            <input type="text" class="form-control @error('owner_phone') is-invalid @enderror" name="owner_phone" value="{{ old('owner_phone') }}" required placeholder="Ej: 3161234567">
                            @error('owner_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Correo Electrónico *</label>
                            <input type="email" class="form-control @error('owner_email') is-invalid @enderror" name="owner_email" value="{{ old('owner_email') }}" required>
                            @error('owner_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Otros (Opcional)</label>
                            <textarea class="form-control" name="owner_notes" rows="2" placeholder="Información adicional del propietario">{{ old('owner_notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4" required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ciudad *</label>
                        <select class="form-select @error('location') is-invalid @enderror" name="location" required>
                            <option value="">Seleccionar ciudad</option>
                            <option value="Armenia" {{ old('location') == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                            <option value="Calarcá" {{ old('location') == 'Calarcá' ? 'selected' : '' }}>Calarcá</option>
                            <option value="Circasia" {{ old('location') == 'Circasia' ? 'selected' : '' }}>Circasia</option>
                            <option value="Córdoba" {{ old('location') == 'Córdoba' ? 'selected' : '' }}>Córdoba</option>
                            <option value="Filandia" {{ old('location') == 'Filandia' ? 'selected' : '' }}>Filandia</option>
                            <option value="Génova" {{ old('location') == 'Génova' ? 'selected' : '' }}>Génova</option>
                            <option value="La Tebaida" {{ old('location') == 'La Tebaida' ? 'selected' : '' }}>La Tebaida</option>
                            <option value="Montenegro" {{ old('location') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                            <option value="Pijao" {{ old('location') == 'Pijao' ? 'selected' : '' }}>Pijao</option>
                            <option value="Quimbaya" {{ old('location') == 'Quimbaya' ? 'selected' : '' }}>Quimbaya</option>
                            <option value="Salento" {{ old('location') == 'Salento' ? 'selected' : '' }}>Salento</option>
                            <option value="Buenavista" {{ old('location') == 'Buenavista' ? 'selected' : '' }}>Buenavista</option>
                        </select>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Barrio</label>
                        <select class="form-select" name="neighborhood">
                            <option value="">Seleccionar barrio</option>
                        </select>
                        <small class="text-muted">Seleccione primero la ciudad</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Dirección Exacta del Inmueble *</label>
                        <textarea class="form-control @error('property_address') is-invalid @enderror" name="property_address" rows="2" required placeholder="Ej: Carrera 15 # 20-30, Apartamento 501">{{ old('property_address') }}</textarea>
                        @error('property_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-danger">
                            <i class="fas fa-lock me-1"></i><strong>CONFIDENCIAL:</strong> Solo visible para el administrador
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tipo de Propiedad *</label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" id="propertyType" required>
                            <option value="">Seleccionar tipo</option>
                            <option value="finca" {{ old('type') == 'finca' ? 'selected' : '' }}>Finca</option>
                            <option value="apartamento" {{ old('type') == 'apartamento' ? 'selected' : '' }}>Apartamento</option>
                            <option value="casa" {{ old('type') == 'casa' ? 'selected' : '' }}>Casa</option>
                            <option value="local" {{ old('type') == 'local' ? 'selected' : '' }}>Local</option>
                            <option value="casa lote" {{ old('type') == 'casa lote' ? 'selected' : '' }}>Casa Lote</option>
                            <option value="lote" {{ old('type') == 'lote' ? 'selected' : '' }}>Lote</option>
                            <option value="chalet" {{ old('type') == 'chalet' ? 'selected' : '' }}>Chalet</option>
                            <option value="edificio" {{ old('type') == 'edificio' ? 'selected' : '' }}>Edificio</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Modalidad *</label>
                        <select class="form-select @error('modality') is-invalid @enderror" name="modality" required>
                            <option value="">Seleccionar modalidad</option>
                            <option value="venta" {{ old('modality') == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="arriendo" {{ old('modality') == 'arriendo' ? 'selected' : '' }}>Arriendo</option>
                            <option value="arriendo y venta" {{ old('modality') == 'arriendo y venta' ? 'selected' : '' }}>Arriendo y Venta</option>
                        </select>
                        @error('modality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3" id="salePrice">
                        <label class="form-label">Precio de Venta</label>
                        <input type="text" class="form-control price-input @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" placeholder="Precio en COP">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3" id="rentPrice" style="display: none;">
                        <label class="form-label">Precio de Arriendo Mensual</label>
                        <input type="text" class="form-control price-input @error('rent_price') is-invalid @enderror" name="rent_price" value="{{ old('rent_price') }}" placeholder="Arriendo mensual en COP">
                        @error('rent_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Habitaciones</label>
                                <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" name="bedrooms" value="{{ old('bedrooms') }}">
                                @error('bedrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Baños</label>
                                <input type="number" class="form-control @error('bathrooms') is-invalid @enderror" name="bathrooms" value="{{ old('bathrooms') }}">
                                @error('bathrooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Área (m²)</label>
                        <input type="number" step="0.01" class="form-control @error('area') is-invalid @enderror" name="area" value="{{ old('area') }}" placeholder="Ej: 85.50">
                        @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Parqueadero</label>
                        <select class="form-select @error('parking') is-invalid @enderror" name="parking">
                            <option value="">Sin parqueadero</option>
                            <option value="privado" {{ old('parking') == 'privado' ? 'selected' : '' }}>Privado</option>
                            <option value="publico" {{ old('parking') == 'publico' ? 'selected' : '' }}>Público</option>
                            <option value="comunal" {{ old('parking') == 'comunal' ? 'selected' : '' }}>Comunal</option>
                        </select>
                        @error('parking')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Número de Parqueaderos</label>
                        <input type="number" class="form-control @error('parking_spaces') is-invalid @enderror" name="parking_spaces" value="{{ old('parking_spaces', 0) }}" min="0">
                        @error('parking_spaces')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- Campos específicos para Casas y Apartamentos -->
            <div id="houseApartmentFields" style="display: none;">
                <hr>
                <h5 class="text-primary mb-3">
                    <i class="fas fa-building me-2"></i>Información Específica para Casas y Apartamentos
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">Características Internas</h6>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="living_dining_room" value="1" {{ old('living_dining_room') ? 'checked' : '' }}>
                            <label class="form-check-label">Sala y Comedor</label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="laundry_area" value="1" {{ old('laundry_area') ? 'checked' : '' }}>
                            <label class="form-check-label">Zona de Lavado</label>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de Pisos</label>
                            <select class="form-select" name="floor_type">
                                <option value="">Seleccionar</option>
                                <option value="cerámica" {{ old('floor_type') == 'cerámica' ? 'selected' : '' }}>Cerámica</option>
                                <option value="baldosa" {{ old('floor_type') == 'baldosa' ? 'selected' : '' }}>Baldosa</option>
                                <option value="madera" {{ old('floor_type') == 'madera' ? 'selected' : '' }}>Madera</option>
                                <option value="laminado" {{ old('floor_type') == 'laminado' ? 'selected' : '' }}>Laminado</option>
                                <option value="granito" {{ old('floor_type') == 'granito' ? 'selected' : '' }}>Granito</option>
                                <option value="cemento" {{ old('floor_type') == 'cemento' ? 'selected' : '' }}>Cemento</option>
                            </select>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="water_heater" value="1" {{ old('water_heater') ? 'checked' : '' }}>
                            <label class="form-check-label">Calentador</label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="with_store" value="1" {{ old('with_store') ? 'checked' : '' }}>
                            <label class="form-check-label">Con Local</label>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Valor Administración (COP)</label>
                            <input type="number" class="form-control" name="admin_fee" value="{{ old('admin_fee') }}" placeholder="Valor mensual">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-warning mb-3">Características Externas</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Sobre Vía</label>
                            <select class="form-select" name="road_type">
                                <option value="">Seleccionar tipo de vía</option>
                                <option value="via_peatonal" {{ old('road_type') == 'via_peatonal' ? 'selected' : '' }}>Vía Peatonal</option>
                                <option value="via_principal" {{ old('road_type') == 'via_principal' ? 'selected' : '' }}>Vía Principal</option>
                                <option value="via_semi_vehicular" {{ old('road_type') == 'via_semi_vehicular' ? 'selected' : '' }}>Vía Semi Vehicular</option>
                            </select>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="for_remodeling" value="1" {{ old('for_remodeling') ? 'checked' : '' }}>
                            <label class="form-check-label">Para Remodelar</label>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Esquinera o Medianera</label>
                            <select class="form-select" name="corner_or_middle">
                                <option value="">Seleccionar</option>
                                <option value="esquinera" {{ old('corner_or_middle') == 'esquinera' ? 'selected' : '' }}>Esquinera</option>
                                <option value="medianera" {{ old('corner_or_middle') == 'medianera' ? 'selected' : '' }}>Medianera</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Área del Lote (m²)</label>
                            <input type="number" step="0.01" class="form-control" name="lot_area" value="{{ old('lot_area') }}" placeholder="Área del lote">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Ventajas del Inmueble</label>
                            <textarea class="form-control" name="property_advantages" rows="3" placeholder="Ubicación, iluminación, espacios, etc.">{{ old('property_advantages') }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Ventajas del Entorno</label>
                            <textarea class="form-control" name="environment_advantages" rows="3" placeholder="Colegios, centros comerciales, transporte, etc.">{{ old('environment_advantages') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Campos específicos para Edificios -->
            <div id="buildingFields" style="display: none;">
                <hr>
                <h5 class="text-info mb-3">
                    <i class="fas fa-building me-2"></i>Información Específica para Edificios
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Características del Edificio</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Total de Pisos</label>
                            <input type="number" class="form-control" name="total_floors" value="{{ old('total_floors') }}" min="1" placeholder="Ej: 10">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Número de Piso (si es apartamento)</label>
                            <input type="number" class="form-control" name="floor_number" value="{{ old('floor_number') }}" min="1" placeholder="Ej: 5">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="elevator" value="1" {{ old('elevator') ? 'checked' : '' }}>
                                    <label class="form-check-label">Ascensor</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="security" value="1" {{ old('security') ? 'checked' : '' }}>
                                    <label class="form-check-label">Portería/Seguridad</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Áreas Comunes</label>
                            <textarea class="form-control" name="common_areas" rows="3" placeholder="Salón social, gimnasio, piscina, etc.">{{ old('common_areas') }}</textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pool" value="1" {{ old('pool') ? 'checked' : '' }}>
                                    <label class="form-check-label">Piscina</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="gym" value="1" {{ old('gym') ? 'checked' : '' }}>
                                    <label class="form-check-label">Gimnasio</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="social_area" value="1" {{ old('social_area') ? 'checked' : '' }}>
                                    <label class="form-check-label">Área Social</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-warning mb-3">Información Adicional</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Cuota de Administración (COP)</label>
                            <input type="number" class="form-control" name="hoa_fee" value="{{ old('hoa_fee') }}" placeholder="Valor mensual">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="furnished" value="1" {{ old('furnished') ? 'checked' : '' }}>
                                    <label class="form-check-label">Amoblado</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pets_allowed" value="1" {{ old('pets_allowed') ? 'checked' : '' }}>
                                    <label class="form-check-label">Permite Mascotas</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Muebles Incluidos</label>
                            <textarea class="form-control" name="included_furniture" rows="2" placeholder="Descripción de muebles incluidos">{{ old('included_furniture') }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Restricciones</label>
                            <textarea class="form-control" name="restrictions" rows="2" placeholder="Restricciones del edificio o unidad">{{ old('restrictions') }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Transporte Cercano</label>
                            <textarea class="form-control" name="transportation" rows="2" placeholder="Estaciones de bus, metro, etc.">{{ old('transportation') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Campos específicos para Locales Comerciales -->
            <div id="commercialFields" style="display: none;">
                <hr>
                <h5 class="text-warning mb-3">
                    <i class="fas fa-store me-2"></i>Información Específica para Locales Comerciales
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">Características Comerciales</h6>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="commercial_use" value="1" {{ old('commercial_use') ? 'checked' : '' }}>
                            <label class="form-check-label">Uso Comercial Permitido</label>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Zonificación</label>
                            <select class="form-select" name="zoning">
                                <option value="">Seleccionar</option>
                                <option value="comercial" {{ old('zoning') == 'comercial' ? 'selected' : '' }}>Comercial</option>
                                <option value="mixto" {{ old('zoning') == 'mixto' ? 'selected' : '' }}>Mixto</option>
                                <option value="industrial" {{ old('zoning') == 'industrial' ? 'selected' : '' }}>Industrial</option>
                                <option value="oficinas" {{ old('zoning') == 'oficinas' ? 'selected' : '' }}>Oficinas</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Lugares Cercanos</label>
                            <textarea class="form-control" name="nearby_places" rows="3" placeholder="Centros comerciales, bancos, restaurantes, etc.">{{ old('nearby_places') }}</textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-info mb-3">Detalles del Local</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Frente del Local (metros)</label>
                            <input type="number" step="0.01" class="form-control" name="front_meters" value="{{ old('front_meters') }}" placeholder="Ancho del frente">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Altura del Local (metros)</label>
                            <input type="number" step="0.01" class="form-control" name="height_meters" value="{{ old('height_meters') }}" placeholder="Altura interior">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Sobre Vía</label>
                            <select class="form-select" name="road_type">
                                <option value="">Seleccionar tipo de vía</option>
                                <option value="via_peatonal" {{ old('road_type') == 'via_peatonal' ? 'selected' : '' }}>Vía Peatonal</option>
                                <option value="via_principal" {{ old('road_type') == 'via_principal' ? 'selected' : '' }}>Vía Principal</option>
                                <option value="via_semi_vehicular" {{ old('road_type') == 'via_semi_vehicular' ? 'selected' : '' }}>Vía Semi Vehicular</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Ventajas Comerciales</label>
                            <textarea class="form-control" name="property_advantages" rows="3" placeholder="Alto flujo peatonal, visibilidad, etc.">{{ old('property_advantages') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Campos específicos para Lotes y Fincas -->
            <div id="lotFarmFields" style="display: none;">
                <hr>
                <h5 class="text-success mb-3">
                    <i class="fas fa-seedling me-2"></i>Información Específica para Lotes y Fincas
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Descripción</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Topografía</label>
                            <select class="form-select" name="topography">
                                <option value="">Seleccionar</option>
                                <option value="plana" {{ old('topography') == 'plana' ? 'selected' : '' }}>Plana</option>
                                <option value="ondulada" {{ old('topography') == 'ondulada' ? 'selected' : '' }}>Ondulada</option>
                                <option value="montañosa" {{ old('topography') == 'montañosa' ? 'selected' : '' }}>Montañosa</option>
                                <option value="quebrada" {{ old('topography') == 'quebrada' ? 'selected' : '' }}>Quebrada</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Vías de Acceso</label>
                            <textarea class="form-control" name="access_roads" rows="2" placeholder="Describe las vías de acceso">{{ old('access_roads') }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Zona</label>
                            <select class="form-select" name="zone">
                                <option value="">Seleccionar</option>
                                <option value="urbana" {{ old('zone') == 'urbana' ? 'selected' : '' }}>Urbana</option>
                                <option value="rural" {{ old('zone') == 'rural' ? 'selected' : '' }}>Rural</option>
                                <option value="suburbana" {{ old('zone') == 'suburbana' ? 'selected' : '' }}>Suburbana</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Servicios</label>
                            <textarea class="form-control" name="services" rows="2" placeholder="Agua, luz, gas, internet, etc.">{{ old('services') }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Encerrado en</label>
                            <input type="text" class="form-control" name="enclosed_in" value="{{ old('enclosed_in') }}" placeholder="Alambre, malla, muro, etc.">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Clima</label>
                            <select class="form-select" name="climate">
                                <option value="">Seleccionar</option>
                                <option value="cálido" {{ old('climate') == 'cálido' ? 'selected' : '' }}>Cálido</option>
                                <option value="templado" {{ old('climate') == 'templado' ? 'selected' : '' }}>Templado</option>
                                <option value="frío" {{ old('climate') == 'frío' ? 'selected' : '' }}>Frío</option>
                                <option value="tropical" {{ old('climate') == 'tropical' ? 'selected' : '' }}>Tropical</option>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="has_well" value="1" {{ old('has_well') ? 'checked' : '' }}>
                                    <label class="form-check-label">Tiene Pozo</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="in_perimeter" value="1" {{ old('in_perimeter') ? 'checked' : '' }}>
                                    <label class="form-check-label">En Perímetro</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-warning mb-3">Otros Datos</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Licencias</label>
                            <textarea class="form-control" name="licenses" rows="2" placeholder="Licencias de construcción, ambientales, etc.">{{ old('licenses') }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Impuestos (COP)</label>
                            <input type="number" class="form-control" name="taxes" value="{{ old('taxes') }}" placeholder="Valor anual de impuestos">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Área Total (m²)</label>
                            <input type="number" step="0.01" class="form-control" name="total_area" value="{{ old('total_area') }}" placeholder="Área total del terreno">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Estrato</label>
                            <select class="form-select" name="stratum">
                                <option value="">Seleccionar</option>
                                @for($i = 1; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ old('stratum') == $i ? 'selected' : '' }}>Estrato {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Afectación</label>
                            <input type="text" class="form-control" name="affectation" value="{{ old('affectation') }}" placeholder="Especificar si tiene alguna afectación">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Acepta Fondo</label>
                            <input type="text" class="form-control" name="accepts_fund" value="{{ old('accepts_fund') }}" placeholder="Especificar qué tipo de fondo acepta">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Apto para Cultivos de</label>
                            <textarea class="form-control" name="suitable_crops" rows="2" placeholder="Café, plátano, aguacate, etc.">{{ old('suitable_crops') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr>
            <h5 class="text-primary mb-4">
                <i class="fas fa-camera me-2"></i>Archivos Multimedia
            </h5>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Imágenes de la Propiedad</label>
                        <input type="file" class="form-control @error('images.*') is-invalid @enderror" 
                               name="images[]" multiple accept="image/*" id="propertyImages">
                        @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Máximo 20 imágenes. Formatos: JPG, PNG, WEBP</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Imagen Panorámica (360°)</label>
                        <input type="file" class="form-control @error('panoramic') is-invalid @enderror" 
                               name="panoramic" accept="image/*">
                        @error('panoramic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Imagen panorámica o 360° de la propiedad</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Video de la Propiedad</label>
                        <input type="file" class="form-control @error('video') is-invalid @enderror" 
                               name="video" accept="video/*">
                        @error('video')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Video promocional. Máximo 50MB. Formatos: MP4, MOV, AVI</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Planos de la Propiedad</label>
                        <input type="file" class="form-control @error('blueprints.*') is-invalid @enderror" 
                               name="blueprints[]" multiple accept=".pdf,image/*">
                        @error('blueprints.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Planos arquitectónicos. Formatos: PDF, JPG, PNG</small>
                    </div>
                </div>
            </div>
            
            <hr>
            <h6 class="text-danger mb-3">
                <i class="fas fa-lock me-2"></i>Documentos Privados (Solo Administrador)
            </h6>
            
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Documentos Confidenciales</label>
                        <input type="file" class="form-control @error('private_documents.*') is-invalid @enderror" 
                               name="private_documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                        @error('private_documents.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-danger">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>PRIVADO:</strong> Escrituras, cédulas, certificados, etc. Solo visible para administradores
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Recomendaciones:</strong>
                <ul class="mb-0 mt-2">
                    <li>Sube imágenes de alta calidad para mejor presentación</li>
                    <li>Incluye fotos de todas las habitaciones y áreas importantes</li>
                    <li>La imagen panorámica mejora la experiencia del cliente</li>
                    <li>Los videos aumentan el interés en la propiedad</li>
                </ul>
            </div>
            
            <div class="alert alert-warning">
                <i class="fas fa-shield-alt me-2"></i>
                <strong>Seguridad:</strong> Los documentos privados están protegidos y solo son accesibles desde el panel administrativo.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Guardar
                </button>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const propertyType = document.getElementById('propertyType');
    const modalitySelect = document.querySelector('select[name="modality"]');
    const salePrice = document.getElementById('salePrice');
    const rentPrice = document.getElementById('rentPrice');
    const lotFarmFields = document.getElementById('lotFarmFields');
    const houseApartmentFields = document.getElementById('houseApartmentFields');
    const buildingFields = document.getElementById('buildingFields');
    const commercialFields = document.getElementById('commercialFields');
    const propertyImages = document.getElementById('propertyImages');
    
    function togglePriceFields() {
        const modality = modalitySelect.value;
        
        if (modality === 'venta') {
            salePrice.style.display = 'block';
            rentPrice.style.display = 'none';
            salePrice.querySelector('input').required = true;
            rentPrice.querySelector('input').required = false;
        } else if (modality === 'arriendo') {
            salePrice.style.display = 'none';
            rentPrice.style.display = 'block';
            salePrice.querySelector('input').required = false;
            rentPrice.querySelector('input').required = true;
        } else if (modality === 'arriendo y venta') {
            salePrice.style.display = 'block';
            rentPrice.style.display = 'block';
            salePrice.querySelector('input').required = true;
            rentPrice.querySelector('input').required = true;
        } else {
            salePrice.style.display = 'block';
            rentPrice.style.display = 'none';
            salePrice.querySelector('input').required = true;
            rentPrice.querySelector('input').required = false;
        }
    }
    
    function toggleSpecificFields() {
        const selectedType = propertyType.value;
        
        // Ocultar todos los campos primero
        lotFarmFields.style.display = 'none';
        houseApartmentFields.style.display = 'none';
        buildingFields.style.display = 'none';
        commercialFields.style.display = 'none';
        
        // Mostrar campos según el tipo
        if (selectedType === 'lote' || selectedType === 'finca') {
            lotFarmFields.style.display = 'block';
        } else if (selectedType === 'casa' || selectedType === 'chalet') {
            houseApartmentFields.style.display = 'block';
        } else if (selectedType === 'apartamento' || selectedType === 'edificio') {
            houseApartmentFields.style.display = 'block';
            buildingFields.style.display = 'block';
        } else if (selectedType === 'casa lote') {
            houseApartmentFields.style.display = 'block';
            lotFarmFields.style.display = 'block';
        } else if (selectedType === 'local') {
            commercialFields.style.display = 'block';
        }
    }
    
    // Validar límite de imágenes
    function validateImageLimit() {
        if (propertyImages.files.length > 20) {
            alert('Máximo 20 imágenes permitidas. Por favor, selecciona menos archivos.');
            propertyImages.value = '';
            return false;
        }
        return true;
    }
    
    propertyType.addEventListener('change', toggleSpecificFields);
    modalitySelect.addEventListener('change', togglePriceFields);
    propertyImages.addEventListener('change', validateImageLimit);
    
    // Verificar al cargar la página
    toggleSpecificFields();
    togglePriceFields();
});
</script>

<script src="{{ asset('js/neighborhoods.js') }}">    
    // Formateo de precios
    const priceInputs = document.querySelectorAll('.price-input');
    
    priceInputs.forEach(input => {
        if (input.value) {
            input.value = formatNumber(input.value.replace(/\./g, ''));
        }
        
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = formatNumber(value);
        });
        
        document.querySelector('form').addEventListener('submit', function() {
            priceInputs.forEach(priceInput => {
                priceInput.value = priceInput.value.replace(/\./g, '');
            });
        });
    });
    
    function formatNumber(num) {
        if (!num) return '';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
</script>
@endsection