<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if (!$user->role) {
            $user->role = 'admin';
            $user->save();
        }
        
        if ($user->role === 'asesor') {
            return view('asesor.dashboard');
        }
        
        return view('dashboard.index');
    }
}
