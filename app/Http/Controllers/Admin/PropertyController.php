<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Controlador Administrativo de Propiedades
 * 
 * Maneja todas las operaciones CRUD de propiedades desde el panel
 * administrativo, incluyendo generación de fichas técnicas en PDF.
 * 
 * @package App\Http\Controllers\Admin
 * @author Faiver Clavijo <faiver@example.com>
 * @version 1.0.0
 * @since 2024-01-01
 */
class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (in_array($request->route()->getName(), ['admin.properties.index', 'admin.properties.show', 'admin.properties.edit', 'admin.properties.update', 'admin.properties.destroy'])) {
                if (auth()->user()->role !== 'admin') {
                    return redirect('/dashboard');
                }
            }
            return $next($request);
        });
    }
    
    /**
     * Muestra el listado paginado de propiedades en el panel admin
     * 
     * @return \Illuminate\View\View Vista con listado paginado de propiedades
     */
    public function index()
    {
        $properties = Property::paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    // Mostrar el formulario para crear una nueva propiedad
    public function create()
    {
        return view('admin.properties.create');
    }
    
    // Mostrar el formulario para crear una nueva propiedad como asesor
    public function createAsesor()
    {
        if (auth()->user()->role !== 'asesor') {
            return redirect('/dashboard');
        }
        return view('admin.properties.create');
    }

    // Guardar una nueva propiedad en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            // Datos del propietario
            'owner_name' => 'required|string|max:255',
            'owner_id_number' => 'required|string|max:50',
            'owner_address' => 'required|string',
            'owner_phone' => 'required|string|max:50',
            'owner_email' => 'required|email|max:255',
            'owner_notes' => 'nullable|string',
            
            // Datos de la propiedad
            'title' => 'required|string|max:255',
            'description' => 'required',
            'location' => 'required|string|max:255',
            'property_address' => 'required|string',
            'type' => 'required|in:finca,apartamento,casa,local,casa lote,lote,chalet,edificio',
            'modality' => 'required|in:venta,arriendo,arriendo y venta',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'area' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'rent_price' => 'nullable|numeric',
            'images' => 'nullable|array|max:20',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'panoramic' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:51200',
            'blueprints' => 'nullable|array|max:10',
            'blueprints.*' => 'nullable|mimes:pdf,jpeg,png,jpg|max:5120',
            'private_documents' => 'nullable|array|max:15',
            'private_documents.*' => 'nullable|mimes:pdf,jpeg,png,jpg|max:10240',
            'parking' => 'nullable|in:privado,publico,comunal',
            'parking_spaces' => 'nullable|integer|min:0'
        ]);

        $data = $request->except(['images', 'panoramic', 'video', 'blueprints', 'private_documents']);
        
        // Limpiar formato de precios
        if (isset($data['price'])) {
            $data['price'] = str_replace('.', '', $data['price']);
        }
        if (isset($data['rent_price'])) {
            $data['rent_price'] = str_replace('.', '', $data['rent_price']);
        }
        
        // Asignar valores por defecto para campos vacíos
        $data['area'] = $data['area'] ?? 0;
        $data['bedrooms'] = $data['bedrooms'] ?? 0;
        $data['bathrooms'] = $data['bathrooms'] ?? 0;
        $data['parking_spaces'] = $data['parking_spaces'] ?? 0;
        
        // Manejar precios según modalidad
        if ($data['modality'] === 'arriendo') {
            $data['price'] = $data['rent_price'] ?? 0;
        } elseif ($data['modality'] === 'venta') {
            $data['price'] = $data['price'] ?? 0;
            $data['rent_price'] = null;
        } else { // arriendo y venta
            $data['price'] = $data['price'] ?? 0;
            $data['rent_price'] = $data['rent_price'] ?? 0;
        }
        
        $property = new Property($data);
        $property->status = 1;

        // Procesar imágenes
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties/images', 'public');
                $this->applyWatermark($path);
                $images[] = $path;
            }
        }
        $property->images = $images;
        
        // Procesar imagen panorámica
        if ($request->hasFile('panoramic')) {
            $property->panoramic = $request->file('panoramic')->store('properties/panoramic', 'public');
        }
        
        // Procesar video
        if ($request->hasFile('video')) {
            $property->video = $request->file('video')->store('properties/videos', 'public');
        }
        
        // Procesar planos
        $blueprints = [];
        if ($request->hasFile('blueprints')) {
            foreach ($request->file('blueprints') as $blueprint) {
                $blueprints[] = $blueprint->store('properties/blueprints', 'public');
            }
        }
        $property->blueprints = $blueprints;
        
        // Procesar documentos privados (solo para administrador)
        $privateDocuments = [];
        if ($request->hasFile('private_documents')) {
            foreach ($request->file('private_documents') as $document) {
                $privateDocuments[] = $document->store('properties/private', 'private');
            }
        }
        $property->private_documents = $privateDocuments;

        $property->save();
        
        // Disparar alertas para la nueva propiedad
        $this->checkPropertyAlerts($property);

        return redirect()->route('admin.properties.index')->with('success', 'Propiedad creada exitosamente.');
    }

    // Mostrar una propiedad específica
    public function show($id)
    {
        $property = Property::findOrFail($id);
        return view('admin.properties.show', compact('property'));
    }

    // Mostrar el formulario para editar una propiedad
    public function edit($id)
    {
        $property = Property::findOrFail($id);
        return view('admin.properties.edit', compact('property'));
    }

    // Actualizar una propiedad en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'location' => 'required|string|max:255',
            'type' => 'required|in:finca,apartamento,casa,local,casa lote,lote,chalet,edificio',
            'modality' => 'required|in:venta,arriendo,arriendo y venta',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'area' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'rent_price' => 'nullable|numeric',
            'images' => 'nullable|array|max:20',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'panoramic' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:51200',
            'blueprints' => 'nullable|array|max:10',
            'blueprints.*' => 'nullable|mimes:pdf,jpeg,png,jpg|max:5120',
            'private_documents' => 'nullable|array|max:15',
            'private_documents.*' => 'nullable|mimes:pdf,jpeg,png,jpg|max:10240',
            'parking' => 'nullable|in:privado,publico,comunal',
            'parking_spaces' => 'nullable|integer|min:0'
        ]);

        $property = Property::findOrFail($id);
        $data = $request->except('images');
        
        // Limpiar formato de precios
        if (isset($data['price'])) {
            $data['price'] = str_replace('.', '', $data['price']);
        }
        if (isset($data['rent_price'])) {
            $data['rent_price'] = str_replace('.', '', $data['rent_price']);
        }
        
        // Asignar valores por defecto para campos vacíos
        $data['area'] = $data['area'] ?? 0;
        $data['bedrooms'] = $data['bedrooms'] ?? 0;
        $data['bathrooms'] = $data['bathrooms'] ?? 0;
        $data['parking_spaces'] = $data['parking_spaces'] ?? 0;
        
        // Manejar precios según modalidad
        if ($data['modality'] === 'arriendo') {
            $data['price'] = $data['rent_price'] ?? 0;
        } elseif ($data['modality'] === 'venta') {
            $data['price'] = $data['price'] ?? 0;
            $data['rent_price'] = null;
        } else { // arriendo y venta
            $data['price'] = $data['price'] ?? 0;
            $data['rent_price'] = $data['rent_price'] ?? 0;
        }
        
        $property->fill($data);

        if ($request->hasFile('images')) {
            $images = $property->images ?? [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $this->applyWatermark($path);
                $images[] = $path;
            }
            $property->images = $images;
        }

        $property->save();

        return redirect()->route('admin.properties.index')->with('success', 'Propiedad actualizada exitosamente.');
    }
    
    private function checkPropertyAlerts($property)
    {
        $alerts = \App\Models\PropertyAlert::where('active', true)->get();
        
        foreach ($alerts as $alert) {
            if ($this->propertyMatchesAlert($property, $alert)) {
                \Log::info("Nueva propiedad coincide con alerta de {$alert->email}: {$property->title}");
                // Aquí se puede enviar email o notificación
            }
        }
    }
    
    private function propertyMatchesAlert($property, $alert)
    {
        if ($alert->location && $property->location !== $alert->location) return false;
        if ($alert->type && $property->type !== $alert->type) return false;
        if ($alert->modality && !str_contains($property->modality, $alert->modality)) return false;
        
        $propertyPrice = $alert->modality === 'arriendo' ? $property->rent_price : $property->price;
        if ($alert->min_price && $propertyPrice < $alert->min_price) return false;
        if ($alert->max_price && $propertyPrice > $alert->max_price) return false;
        if ($alert->min_bedrooms && $property->bedrooms < $alert->min_bedrooms) return false;
        if ($alert->min_area && $property->area < $alert->min_area) return false;
        
        return true;
    }

    // Eliminar una propiedad
    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        // Eliminar la imagen si existe
        if ($property->image) {
            Storage::disk('public')->delete($property->image);
        }
        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Propiedad eliminada exitosamente.');
    }
    
    /**
     * Genera y descarga la ficha técnica de una propiedad en formato PDF
     * 
     * Crea un documento PDF profesional con toda la información de la propiedad,
     * incluyendo logo corporativo, características técnicas y galería de imágenes.
     * 
     * @param int $id ID de la propiedad
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse Descarga del PDF
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Si no existe la propiedad
     * 
     * @example
     * GET /admin/properties/123/technical-sheet
     */
    public function generateTechnicalSheet($id)
    {
        $property = Property::findOrFail($id);
        
        $data = [
            'property' => $property,
            'date' => now()->format('d/m/Y'),
            'showAddress' => $property->type === 'arriendo'
        ];
        
        $pdf = Pdf::loadView('admin.properties.technical-sheet', $data);
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'ficha-tecnica-' . $property->id . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
    
    private function applyWatermark($imagePath)
    {
        if (!\App\Models\SiteSetting::getBool('watermark_enabled', false)) {
            return;
        }
        
        $watermarkPath = \App\Models\SiteSetting::get('watermark_image');
        if (!$watermarkPath || !\Storage::disk('public')->exists($watermarkPath)) {
            return;
        }
        
        try {
            $image = \Intervention\Image\ImageManager::gd()->read(\Storage::disk('public')->path($imagePath));
            $watermark = \Intervention\Image\ImageManager::gd()->read(\Storage::disk('public')->path($watermarkPath));
            
            $opacity = (int) \App\Models\SiteSetting::get('watermark_opacity', 50);
            $position = \App\Models\SiteSetting::get('watermark_position', 'bottom-right');
            
            // Redimensionar marca de agua si es muy grande
            $maxWidth = $image->width() * 0.3;
            $maxHeight = $image->height() * 0.3;
            
            if ($watermark->width() > $maxWidth || $watermark->height() > $maxHeight) {
                $watermark->scaleDown($maxWidth, $maxHeight);
            }
            
            // Aplicar opacidad (Intervention Image v3)
            $watermark = $watermark->reduceColors(255)->brightness($opacity - 100);
            
            // Determinar posición
            $x = 0; $y = 0;
            switch ($position) {
                case 'top-left':
                    $x = 20; $y = 20;
                    break;
                case 'top-right':
                    $x = $image->width() - $watermark->width() - 20;
                    $y = 20;
                    break;
                case 'center':
                    $x = ($image->width() - $watermark->width()) / 2;
                    $y = ($image->height() - $watermark->height()) / 2;
                    break;
                case 'bottom-left':
                    $x = 20;
                    $y = $image->height() - $watermark->height() - 20;
                    break;
                case 'bottom-right':
                default:
                    $x = $image->width() - $watermark->width() - 20;
                    $y = $image->height() - $watermark->height() - 20;
                    break;
            }
            
            $image->place($watermark, 'top-left', $x, $y);
            $image->save(\Storage::disk('public')->path($imagePath));
            
        } catch (\Exception $e) {
            \Log::error('Error aplicando marca de agua: ' . $e->getMessage());
        }
    }
}
