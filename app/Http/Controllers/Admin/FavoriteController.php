<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\PropertyAlert;

class FavoriteController extends Controller
{
    public function favorites()
    {
        $favorites = Favorite::with('property')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.favorites.index', compact('favorites'));
    }

    public function alerts()
    {
        $alerts = PropertyAlert::orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.alerts.index', compact('alerts'));
    }

    public function toggleAlert(PropertyAlert $alert)
    {
        $alert->update(['active' => !$alert->active]);
        
        $status = $alert->active ? 'activada' : 'desactivada';
        return redirect()->back()->with('success', "Alerta {$status} exitosamente");
    }
}