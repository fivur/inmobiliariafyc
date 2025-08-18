<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

/**
 * Modelo Property - Gestión de Propiedades Inmobiliarias
 * 
 * Representa una propiedad inmobiliaria en el sistema con todas sus
 * características, ubicación, precio y datos técnicos.
 * 
 * @package App\Models
 * @author Faiver Clavijo <faiver@example.com>
 * @version 1.0.0
 * 
 * @property int $id Identificador único de la propiedad
 * @property string $title Título descriptivo de la propiedad
 * @property string $description Descripción detallada
 * @property string $location Ciudad/ubicación de la propiedad
 * @property string|null $neighborhood Barrio específico
 * @property string $type Tipo de propiedad (casa, apartamento, finca, etc.)
 * @property decimal $price Precio de la propiedad
 * @property int|null $bedrooms Número de habitaciones
 * @property int|null $bathrooms Número de baños
 * @property decimal|null $area Área construida en m²
 * @property decimal|null $lot_area Área del lote en m²
 * @property decimal|null $total_area Área total en m²
 * @property int|null $stratum Estrato socioeconómico
 * @property int|null $construction_year Año de construcción
 * @property string|null $floor_type Tipo de pisos
 * @property decimal|null $admin_fee Valor administración mensual
 * @property decimal|null $taxes Impuestos anuales
 * @property boolean $status Estado activo/inactivo
 * @property boolean $featured Propiedad destacada
 * @property \Carbon\Carbon|null $featured_until Fecha límite destacado
 * @property \Carbon\Carbon $created_at Fecha de creación
 * @property \Carbon\Carbon $updated_at Fecha de última actualización
 */
class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'price', 'rent_price', 'location', 'type', 'modality',
        'bedrooms', 'bathrooms', 'garage', 'image', 'status', 'area',
        'kitchens', 'living_rooms', 'dining_rooms', 'toilets', 'balconies',
        'terraces', 'gardens', 'swimming_pools', 'floors', 'construction_year',
        'renovation_year', 'floor', 'user_id', 'featured', 'featured_until',
        // Campos multimedia
        'images', 'panoramic', 'video', 'blueprints', 'private_documents',
        // Campos de parqueadero
        'parking', 'parking_spaces',
        // Campos específicos para lotes y fincas
        'topography', 'access_roads', 'zone', 'services', 'enclosed_in',
        'climate', 'has_well', 'in_perimeter', 'licenses', 'taxes',
        'total_area', 'stratum', 'affectation', 'accepts_fund', 'suitable_crops',
        // Campos específicos para casas y apartamentos
        'living_dining_room', 'laundry_area', 'floor_type',
        'water_heater', 'with_store', 'admin_fee',
        'road_type', 'corner_or_middle', 'lot_area',
        'for_remodeling', 'property_advantages', 'environment_advantages',
        // Campos adicionales para todos los tipos
        'total_floors', 'floor_number', 'elevator', 'security', 'common_areas',
        'furnished', 'included_furniture', 'pets_allowed', 'restrictions', 'hoa_fee',
        'nearby_places', 'transportation', 'commercial_use', 'zoning',
        'pool', 'gym', 'social_area', 'front_meters', 'height_meters', 'neighborhood'
    ];

    protected $casts = [
        'featured_until' => 'datetime',
        'featured' => 'boolean',
        'has_well' => 'boolean',
        'in_perimeter' => 'boolean',
        'taxes' => 'decimal:2',
        'total_area' => 'decimal:2',
        // Casts para campos multimedia
        'images' => 'array',
        'blueprints' => 'array',
        'private_documents' => 'array',
        // Casts para campos de casas y apartamentos
        'living_dining_room' => 'boolean',
        'laundry_area' => 'boolean',
        'water_heater' => 'boolean',
        'with_store' => 'boolean',
        'admin_fee' => 'decimal:2',
        'lot_area' => 'decimal:2',
        'for_remodeling' => 'boolean',
        // Casts para campos adicionales
        'elevator' => 'boolean',
        'security' => 'boolean',
        'furnished' => 'boolean',
        'pets_allowed' => 'boolean',
        'hoa_fee' => 'decimal:2',
        'commercial_use' => 'boolean',
        'pool' => 'boolean',
        'gym' => 'boolean',
        'social_area' => 'boolean',
        'front_meters' => 'decimal:2',
        'height_meters' => 'decimal:2',
    ];

    /**
     * Scope para filtrar propiedades destacadas activas
     * 
     * Filtra propiedades marcadas como destacadas que aún estén
     * dentro del período de destacado o sin fecha límite.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @return \Illuminate\Database\Eloquent\Builder Consulta filtrada
     * 
     * @example
     * Property::featured()->get() // Obtiene todas las propiedades destacadas activas
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true)
                    ->where(function($q) {
                        $q->whereNull('featured_until')
                          ->orWhere('featured_until', '>', now());
                    });
    }

    /**
     * Scope para obtener propiedades con rotación cada 3 días
     * 
     * Utiliza el ID y la fecha actual para crear una rotación
     * determinista que cambia cada 3 días.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query Constructor de consulta
     * @param int $limit Número de propiedades a obtener
     * @return \Illuminate\Database\Eloquent\Builder Consulta con rotación
     */
    public function scopeRotating($query, $limit = 6)
    {
        $daysSinceEpoch = floor(now()->diffInDays('2024-01-01') / 3);
        $seed = $daysSinceEpoch;
        
        return $query->inRandomOrder($seed)->limit($limit);
    }

    /**
     * Scope para propiedades en venta
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForSale($query)
    {
        return $query->where('type', 'venta');
    }

    /**
     * Scope para propiedades en arriendo
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForRent($query)
    {
        return $query->where('type', 'arriendo');
    }

    /**
     * Relación con el modelo User
     * 
     * Establece la relación de pertenencia entre una propiedad
     * y el usuario que la registró en el sistema.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo Relación con User
     * 
     * @example
     * $property->user->name // Obtiene el nombre del propietario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    
    public function inquiries()
    {
        return $this->hasMany(PropertyInquiry::class);
    }
}
