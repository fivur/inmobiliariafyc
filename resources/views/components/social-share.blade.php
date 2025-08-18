@php
    $settings = App\Models\SocialMediaSetting::getSettings();
    $propertyUrl = url()->current();
    $propertyTitle = $property->title ?? 'Propiedad en ' . ($property->location ?? 'Quindío');
    $propertyDescription = Str::limit($property->description ?? 'Excelente propiedad disponible', 100);
@endphp

@if($settings->show_on_properties)
<div class="social-media-section mt-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-success mb-3">
                <i class="fas fa-share-alt me-2"></i>Síguenos y Comparte
            </h5>
            
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary mb-2">Nuestras Redes Sociales:</h6>
                    <div class="d-flex gap-2 mb-3">
                        @if($settings->facebook_url)
                            <a href="{{ $settings->facebook_url }}" target="_blank" class="btn btn-primary btn-sm" title="Síguenos en Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                        @endif
                        @if($settings->instagram_url)
                            <a href="{{ $settings->instagram_url }}" target="_blank" class="btn btn-danger btn-sm" title="Síguenos en Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if($settings->tiktok_url)
                            <a href="{{ $settings->tiktok_url }}" target="_blank" class="btn btn-dark btn-sm" title="Síguenos en TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        @endif
                        @if($settings->youtube_url)
                            <a href="{{ $settings->youtube_url }}" target="_blank" class="btn btn-danger btn-sm" title="Síguenos en YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        @endif
                    </div>
                </div>
                
                @if($settings->auto_share_properties)
                <div class="col-md-6">
                    <h6 class="text-success mb-2">Comparte esta propiedad:</h6>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($propertyUrl) }}" 
                           target="_blank" class="btn btn-outline-primary btn-sm" title="Compartir en Facebook">
                            <i class="fab fa-facebook me-1"></i>Facebook
                        </a>
                        
                        @if($settings->whatsapp_number)
                            <a href="https://wa.me/{{ $settings->whatsapp_number }}?text={{ urlencode($propertyTitle . ' - ' . $propertyUrl) }}" 
                               target="_blank" class="btn btn-outline-success btn-sm" title="Consultar por WhatsApp">
                                <i class="fab fa-whatsapp me-1"></i>WhatsApp
                            </a>
                        @endif
                        
                        <button onclick="copyToClipboard('{{ $propertyUrl }}')" class="btn btn-outline-secondary btn-sm" title="Copiar enlace">
                            <i class="fas fa-copy me-1"></i>Copiar
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Enlace copiado al portapapeles');
    });
}
</script>
@endif