<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('property')
            ->orderBy('appointment_date', 'desc')
            ->paginate(15);
        
        return view('admin.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $properties = Property::where('status', 1)->get();
        return view('admin.appointments.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'client_name' => 'required|string|max:255',
            'client_phone' => 'required|string|max:20',
            'client_email' => 'required|email|max:255',
            'appointment_date' => 'required|date|after:now',
            'notes' => 'nullable|string'
        ]);

        $appointment = Appointment::create($request->all());

        // Enviar notificación por email
        $this->sendNotification($appointment);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Cita agendada exitosamente');
    }

    public function show(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $properties = Property::where('status', 1)->get();
        return view('admin.appointments.edit', compact('appointment', 'properties'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'client_name' => 'required|string|max:255',
            'client_phone' => 'required|string|max:20',
            'client_email' => 'required|email|max:255',
            'appointment_date' => 'required|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $appointment->update($request->all());

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Cita actualizada exitosamente');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Cita eliminada exitosamente');
    }

    private function sendNotification($appointment)
    {
        // Aquí puedes implementar el envío de email y WhatsApp
        // Por ahora solo simularemos la notificación
        
        $message = "Nueva cita agendada:\n";
        $message .= "Cliente: {$appointment->client_name}\n";
        $message .= "Teléfono: {$appointment->client_phone}\n";
        $message .= "Propiedad: {$appointment->property->title}\n";
        $message .= "Fecha: {$appointment->appointment_date->format('d/m/Y H:i')}\n";
        
        // Aquí integrarías con WhatsApp API o email
        \Log::info('Nueva cita agendada', ['appointment' => $appointment->toArray()]);
    }
}