<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Property;
use Carbon\Carbon;

class RotateFeaturedProperties extends Command
{
    protected $signature = 'properties:rotate-featured';
    protected $description = 'Rotate featured properties every 3 days';

    public function handle()
    {
        // Quitar destacado de propiedades vencidas
        Property::where('featured', true)
            ->where('featured_until', '<', now())
            ->update([
                'featured' => false,
                'featured_until' => null
            ]);

        // Si no hay propiedades destacadas activas, seleccionar una nueva
        $activeFeatured = Property::featured()->count();
        
        if ($activeFeatured < 3) { // Mantener máximo 3 propiedades destacadas
            $newFeatured = Property::where('status', 1)
                ->where('featured', false)
                ->inRandomOrder()
                ->limit(3 - $activeFeatured)
                ->get();

            foreach ($newFeatured as $property) {
                $property->update([
                    'featured' => true,
                    'featured_until' => now()->addDays(3)
                ]);
            }

            $this->info('Rotated ' . $newFeatured->count() . ' featured properties.');
        } else {
            $this->info('Featured properties are up to date.');
        }
    }
}
