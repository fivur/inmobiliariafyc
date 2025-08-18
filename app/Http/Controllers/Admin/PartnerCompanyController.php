<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerCompany;
use Illuminate\Http\Request;

class PartnerCompanyController extends Controller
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
        $partners = PartnerCompany::ordered()->paginate(10);
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|max:2048',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->except('logo');
        
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        PartnerCompany::create($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Empresa aliada creada exitosamente');
    }

    public function destroy(PartnerCompany $partner)
    {
        if ($partner->logo) {
            \Storage::disk('public')->delete($partner->logo);
        }
        
        $partner->delete();
        
        return back()->with('success', 'Empresa aliada eliminada exitosamente');
    }
}