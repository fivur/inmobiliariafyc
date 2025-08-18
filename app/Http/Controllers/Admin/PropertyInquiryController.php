<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyInquiry;

class PropertyInquiryController extends Controller
{
    public function index()
    {
        $inquiries = PropertyInquiry::with('property')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function show(PropertyInquiry $inquiry)
    {
        $inquiry->update(['status' => 'read']);
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function markAsReplied(PropertyInquiry $inquiry)
    {
        $inquiry->update(['status' => 'replied']);
        return redirect()->back()->with('success', 'Consulta marcada como respondida');
    }

    public function destroy(PropertyInquiry $inquiry)
    {
        $inquiry->delete();
        return redirect()->route('admin.inquiries.index')->with('success', 'Consulta eliminada exitosamente');
    }
}