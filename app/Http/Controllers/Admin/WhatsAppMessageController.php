<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppMessage;
use Illuminate\Http\Request;

class WhatsAppMessageController extends Controller
{
    public function index()
    {
        $messages = WhatsAppMessage::orderBy('page_type')->orderBy('order')->get();
        return view('admin.whatsapp-messages.index', compact('messages'));
    }

    public function create()
    {
        return view('admin.whatsapp-messages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|unique:whatsapp_messages,key',
            'page_type' => 'required|in:general,home,sale,rent,property,publish',
            'button_text' => 'required|max:100',
            'message_text' => 'required|max:500',
            'icon' => 'nullable|max:10',
            'order' => 'integer|min:0'
        ]);

        WhatsAppMessage::create($request->all());

        return redirect()->route('admin.whatsapp-messages.index')
                        ->with('success', 'Mensaje creado exitosamente');
    }

    public function edit(WhatsAppMessage $whatsappMessage)
    {
        return view('admin.whatsapp-messages.edit', compact('whatsappMessage'));
    }

    public function update(Request $request, WhatsAppMessage $whatsappMessage)
    {
        $request->validate([
            'key' => 'required|unique:whatsapp_messages,key,' . $whatsappMessage->id,
            'page_type' => 'required|in:general,home,sale,rent,property,publish',
            'button_text' => 'required|max:100',
            'message_text' => 'required|max:500',
            'icon' => 'nullable|max:10',
            'order' => 'integer|min:0'
        ]);

        $whatsappMessage->update($request->all());

        return redirect()->route('admin.whatsapp-messages.index')
                        ->with('success', 'Mensaje actualizado exitosamente');
    }

    public function destroy(WhatsAppMessage $whatsappMessage)
    {
        $whatsappMessage->delete();
        return redirect()->route('admin.whatsapp-messages.index')
                        ->with('success', 'Mensaje eliminado exitosamente');
    }

    public function toggleActive(WhatsAppMessage $whatsappMessage)
    {
        $whatsappMessage->update(['active' => !$whatsappMessage->active]);
        return response()->json(['success' => true]);
    }

    public function getMessages(Request $request)
    {
        $pageType = $request->get('page_type', 'general');
        $propertyTitle = $request->get('property_title', '');
        
        // Obtener mensajes específicos de la página
        $messages = WhatsAppMessage::where('page_type', $pageType)
                                  ->where('active', true)
                                  ->orderBy('order')
                                  ->get();
        
        // Si no hay mensajes específicos, usar los generales
        if ($messages->isEmpty()) {
            $messages = WhatsAppMessage::where('page_type', 'general')
                                      ->where('active', true)
                                      ->orderBy('order')
                                      ->get();
        }
        
        // Formatear mensajes para el frontend
        $formattedMessages = $messages->map(function($message) use ($propertyTitle) {
            $messageText = $message->message_text;
            
            // Reemplazar placeholder de título de propiedad
            if ($propertyTitle && strpos($messageText, '{property_title}') !== false) {
                $messageText = str_replace('{property_title}', $propertyTitle, $messageText);
            }
            
            return [
                'text' => ($message->icon ? $message->icon . ' ' : '') . $message->button_text,
                'message' => $messageText
            ];
        });
        
        return response()->json($formattedMessages);
    }
}