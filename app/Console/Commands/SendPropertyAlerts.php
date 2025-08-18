<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Property;
use App\Models\PropertyAlert;
use Illuminate\Support\Facades\Mail;

class SendPropertyAlerts extends Command
{
    protected $signature = 'alerts:send';
    protected $description = 'Enviar alertas de propiedades que coincidan con criterios de usuarios';

    public function handle()
    {
        $alerts = PropertyAlert::where('active', true)->get();
        $newProperties = Property::where('created_at', '>=', now()->subDay())->get();
        
        $sentCount = 0;
        
        foreach ($alerts as $alert) {
            $matchingProperties = $this->findMatchingProperties($alert, $newProperties);
            
            if ($matchingProperties->count() > 0) {
                $this->sendAlertEmail($alert, $matchingProperties);
                $sentCount++;
            }
        }
        
        $this->info("Enviadas {$sentCount} alertas de propiedades");
    }
    
    private function findMatchingProperties($alert, $properties)
    {
        return $properties->filter(function ($property) use ($alert) {
            // Filtrar por ubicación
            if ($alert->location && $property->location !== $alert->location) {
                return false;
            }
            
            // Filtrar por tipo
            if ($alert->type && $property->type !== $alert->type) {
                return false;
            }
            
            // Filtrar por modalidad
            if ($alert->modality && !str_contains($property->modality, $alert->modality)) {
                return false;
            }
            
            // Filtrar por precio
            $propertyPrice = $alert->modality === 'arriendo' ? $property->rent_price : $property->price;
            if ($alert->min_price && $propertyPrice < $alert->min_price) {
                return false;
            }
            if ($alert->max_price && $propertyPrice > $alert->max_price) {
                return false;
            }
            
            // Filtrar por habitaciones
            if ($alert->min_bedrooms && $property->bedrooms < $alert->min_bedrooms) {
                return false;
            }
            
            // Filtrar por área
            if ($alert->min_area && $property->area < $alert->min_area) {
                return false;
            }
            
            return true;
        });
    }
    
    private function sendAlertEmail($alert, $properties)
    {
        // Por ahora solo log, después implementar email real
        \Log::info("Alerta enviada a {$alert->email}: {$properties->count()} propiedades encontradas");
    }
}