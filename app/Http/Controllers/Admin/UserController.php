<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'admin') {
                return redirect('/dashboard');
            }
            return $next($request);
        });
    }
    
    public function index()
    {
        $users = User::where('role', 'asesor')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'asesor',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Asesor creado exitosamente. Credenciales: ' . $request->email . ' / ' . $request->password);
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'No se puede eliminar un administrador');
        }
        
        $user->delete();
        return back()->with('success', 'Asesor eliminado exitosamente');
    }
}