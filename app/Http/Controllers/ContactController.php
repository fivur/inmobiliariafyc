<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        try {
            Mail::to('gerencia@ventadirectaquindio.com')->send(new ContactMail($request->all()));
            
            return back()->with('success', '¡Mensaje enviado correctamente! Te contactaremos pronto.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al enviar el mensaje. Inténtalo nuevamente.');
        }
    }
}