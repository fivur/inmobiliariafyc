<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;

/**
 * Controlador para la gestión pública de propiedades
 * 
 * Maneja todas las funcionalidades públicas relacionadas con propiedades,
 * incluyendo listados, búsquedas, filtros y visualización de detalles.
 * 
 * @package App\Http\Controllers
 * @author Faiver Clavijo <faiver@example.com>
 * @version 1.0.0
 * @since 2024-01-01
 */
class PublicPropertyController extends Controller
{
    /**
     * Muestra el listado principal de propiedades con filtros
     * 
     * Maneja tanto la página de inicio (con propiedades destacadas)
     * como la página de listado completo con sistema de filtros.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros de filtro
     * @return \Illuminate\View\View Vista con propiedades filtradas
     * 
     * @example
     * GET /?search=Armenia&type=casa&min_price=100000000
     * GET /propiedades?bedrooms=3&bathrooms=2
     */
    public function index(Request $request)
    {
        // Si es la página de inicio, mostrar propiedades destacadas y rotativas
        if ($request->route()->getName() === 'home') {
            // Obtener 2 propiedades destacadas
            $featuredProperties = Property::where('status', 1)
                ->featured()
                ->limit(2)
                ->get();
            
            // Si no hay suficientes destacadas, completar con propiedades normales
            if ($featuredProperties->count() < 2) {
                $additionalFeatured = Property::where('status', 1)
                    ->whereNotIn('id', $featuredProperties->pluck('id'))
                    ->inRandomOrder()
                    ->limit(2 - $featuredProperties->count())
                    ->get();
                $featuredProperties = $featuredProperties->concat($additionalFeatured);
            }
            
            // Obtener 4 propiedades en venta (rotación cada 3 días)
            $saleProperties = Property::where('status', 1)
                ->where(function($q) {
                    $q->where('modality', 'venta')
                      ->orWhere('modality', 'arriendo y venta');
                })
                ->whereNotIn('id', $featuredProperties->pluck('id'))
                ->rotating(4)
                ->get();
            
            // Obtener 4 propiedades en arriendo (rotación cada 3 días)
            $rentProperties = Property::where('status', 1)
                ->where(function($q) {
                    $q->where('modality', 'arriendo')
                      ->orWhere('modality', 'arriendo y venta');
                })
                ->whereNotIn('id', $featuredProperties->pluck('id')->concat($saleProperties->pluck('id')))
                ->rotating(4)
                ->get();
            
            $propertyTypes = Property::distinct()->pluck('type');
            
            return view('public.properties.index', compact(
                'featuredProperties', 'saleProperties', 'rentProperties', 'propertyTypes'
            ));
        }

        // Lógica normal para la página de propiedades
        $query = Property::where('status', 1);

        // Filtros de búsqueda mejorados
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('neighborhood', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }
        
        // Nuevos filtros avanzados
        if ($request->filled('min_area')) {
            $query->where('area', '>=', $request->min_area);
        }
        
        if ($request->filled('max_area')) {
            $query->where('area', '<=', $request->max_area);
        }
        
        if ($request->filled('construction_year')) {
            $query->where('construction_year', '>=', $request->construction_year);
        }
        
        if ($request->filled('parking')) {
            $query->whereNotNull('parking');
        }
        
        if ($request->filled('furnished')) {
            $query->where('furnished', true);
        }
        
        if ($request->filled('modality')) {
            if ($request->modality === 'arriendo y venta') {
                $query->where('modality', 'arriendo y venta');
            } else {
                $query->where(function($q) use ($request) {
                    $q->where('modality', $request->modality)
                      ->orWhere('modality', 'arriendo y venta');
                });
            }
        }

        $properties = $query->latest()->paginate(12);
        $propertyTypes = Property::distinct()->pluck('type');

        return view('public.properties.index', compact('properties', 'propertyTypes'));
    }

    /**
     * Muestra los detalles de una propiedad específica
     * 
     * Presenta la información completa de una propiedad junto con
     * propiedades relacionadas del mismo tipo.
     * 
     * @param Property $property Instancia del modelo Property (Route Model Binding)
     * @return \Illuminate\View\View Vista de detalle de propiedad
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Si la propiedad está inactiva
     * 
     * @example
     * GET /propiedades/123 - Muestra detalles de propiedad con ID 123
     */
    public function show(Property $property)
    {
        if (!$property->status) {
            abort(404);
        }

        $relatedProperties = Property::where('status', 1)
            ->where('type', $property->type)
            ->where('id', '!=', $property->id)
            ->limit(3)
            ->get();

        return view('public.properties.show', compact('property', 'relatedProperties'));
    }

    /**
     * Muestra la página "Acerca de nosotros"
     * 
     * @return \Illuminate\View\View Vista de información corporativa
     */
    public function about()
    {
        return view('public.about');
    }

    /**
     * Muestra la página de servicios jurídicos
     * 
     * @return \Illuminate\View\View Vista de servicios ofrecidos
     */
    public function services()
    {
        return view('public.services');
    }

    /**
     * Muestra la página de servicios de cobranza
     * 
     * @return \Illuminate\View\View Vista de servicios de recuperación de cartera
     */
    public function cobranza()
    {
        return view('public.cobranza');
    }

    /**
     * Muestra la página de contacto
     * 
     * @return \Illuminate\View\View Vista de información de contacto
     */
    public function contact()
    {
        return view('public.contact');
    }

    /**
     * Muestra los términos y condiciones
     * 
     * @return \Illuminate\View\View Vista de términos legales
     */
    public function terms()
    {
        return view('public.terms');
    }

    /**
     * Muestra la política de privacidad
     * 
     * @return \Illuminate\View\View Vista de políticas de privacidad
     */
    public function privacy()
    {
        return view('public.privacy');
    }

    /**
     * Muestra propiedades en venta con filtros específicos
     * 
     * Filtra y presenta únicamente propiedades marcadas como 'venta'
     * con opciones de búsqueda por ubicación y rango de precios.
     * 
     * @param Request $request Solicitud con parámetros de filtro
     * @return \Illuminate\View\View Vista de propiedades en venta
     * 
     * @example
     * GET /propiedades-venta?search=Armenia&min_price=100000000&max_price=500000000
     */
    public function sale(Request $request)
    {
        $query = Property::where('status', 1)
            ->where(function($q) {
                $q->where('modality', 'venta')
                  ->orWhere('modality', 'arriendo y venta');
            });

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->latest()->paginate(12);
        return view('public.properties.sale', compact('properties'));
    }

    /**
     * Muestra propiedades en arriendo con filtros específicos
     * 
     * Filtra y presenta únicamente propiedades marcadas como 'arriendo'
     * con opciones de búsqueda por ubicación y rango de precios.
     * 
     * @param Request $request Solicitud con parámetros de filtro
     * @return \Illuminate\View\View Vista de propiedades en arriendo
     * 
     * @example
     * GET /propiedades-arriendo?search=Calarcá&min_price=500000&max_price=2000000
     */
    public function rent(Request $request)
    {
        $query = Property::where('status', 1)
            ->where(function($q) {
                $q->where('modality', 'arriendo')
                  ->orWhere('modality', 'arriendo y venta');
            });

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->latest()->paginate(12);
        return view('public.properties.rent', compact('properties'));
    }

    public function sendInquiry(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string|max:1000'
        ]);

        PropertyInquiry::create($request->all());

        return redirect()->back()->with('success', 'Su consulta ha sido enviada exitosamente. Nos pondremos en contacto pronto.');
    }
}