<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Prova;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    // Show all appointments
    public function index()
    {
$appointments = Appointment::with('customer')
        ->latest()
        ->get();
                return Inertia::render('appointment/Index', [
            'appointments' => $appointments,
        ]);
    }

    // Show create page
    // public function create()
    // {
    //     return Inertia::render('appointment/Create', [
    //     'icustomers' => Customer::selectRaw('id as value, name as label, id')->with('measurements')->take(20)->get(),

    //     ]);
    // }
public function create()
{
    $customers = Customer::select('id as value', 'name as label')
        ->with('measurements')
        ->take(20)
        ->get();

    return Inertia::render('appointment/Create', [
        'icustomers' => $customers,
    ]);
}

    // Store new appointment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required',
            'whatsappNumber' => 'nullable|string|max:20',
            'bookingType' => 'nullable|string|max:255',
            'appointmentType' => 'nullable|string|max:255',
            'eventType' => 'nullable|string|max:255',
            'eventDate' => 'nullable|date',
        ]);

        Appointment::create([
            'customer_id' => $validated['customer_id'],
            'whatsapp_number' => $validated['whatsappNumber'] ?? null,
            'booking_type' => $validated['bookingType'] ?? null,
            'appointment_type' => $validated['appointmentType'] ?? null,
            'event_type' => $validated['eventType'] ?? null,
            'event_date' => $validated['eventDate'] ?? null,
        ]);
 // if appointment_type is 'prova', create a prova
    if ($validated['appointmentType'] === 'prova' && !empty($validated['order_id'])) {
        $order = Order::find($validated['order_id']);

        $provaCount = $order->provas()->count();

        if ($provaCount >= 3) {
            return back()->withErrors([
                'order_id' => 'This order already has the maximum of 3 provas.'
            ]);
        }

        Prova::create([
            'order_id' => $order->id,
            'prova_no' => 'Prova ' . ($provaCount + 1),
            'prova_date' => $validated['eventDate'] ?? now(),
            'notes' => 'Auto-created from appointment',
        ]);
    }
        return redirect()->route('appointments')->with('success', 'Appointment created successfully.');
    }

    // Show edit page
    public function edit(Appointment $appointment)
    {
        // return Inertia::render('appointment/Edit', [
        //     'appointment' => $appointment,
        // ]);
        // dd($appointment);
           return Inertia::render('appointment/Edit', [
        'appointment' => $appointment,
        'icustomers' => Customer::select('id as value', 'name as label')->get(),
    ]);
    }

    // Update existing appointment
    // public function update(Request $request, Appointment $appointment)
    // {
    //     $validated = $request->validate([
    //         'customer_id' => 'required',
    //         'whatsappNumber' => 'nullable|string|max:20',
    //         'bookingType' => 'nullable|string|max:255',
    //         'appointmentType' => 'nullable|string|max:255',
    //         'eventType' => 'nullable|string|max:255',
    //         'eventDate' => 'nullable|date',
    //     ]);

    //     $appointment->update([
    //         'customer_id' => $validated['customer_id'],
    //         'whatsapp_number' => $validated['whatsappNumber'] ?? null,
    //         'booking_type' => $validated['bookingType'] ?? null,
    //         'appointment_type' => $validated['appointmentType'] ?? null,
    //         'event_type' => $validated['eventType'] ?? null,
    //         'event_date' => $validated['eventDate'] ?? null,
    //     ]);

    //     return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully.');
    // }
    public function update(Request $request, Appointment $appointment)
{
    $validated = $request->validate([
        'customer_id' => 'required',
        'whatsapp_number' => 'nullable|string|max:20',
        'booking_type' => 'nullable|string|max:255',
        'appointment_type' => 'nullable|string|max:255',
        'event_type' => 'nullable|string|max:255',
        'event_date' => 'nullable|date',
    ]);

    $appointment->update($validated);

    return redirect()->route('appointments')
                     ->with('success', 'Appointment updated successfully.');
}


    // Delete appointment
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }
}
