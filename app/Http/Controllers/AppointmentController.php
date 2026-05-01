<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create()
{
    $patients = \App\Models\Patient::all();
    $doctors = \App\Models\Doctor::all();
    $rooms = \App\Models\Room::all(); // Make sure this line exists!
    return view('appointments.create', compact('patients', 'doctors', 'rooms'));
}

    public function store(Request $request)
{
    $validated = $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'doctor_id' => 'required|exists:doctors,id',
        'room_id' => 'required|exists:rooms,id',
        'appointment_time' => 'required|date',
        'base_fee' => 'required|numeric',
        'additional_charges' => 'nullable|numeric',
        'status' => 'required',
        'supply_id' => 'nullable|exists:inventories,id', // For Task 4
    ]);

    $validated['total_fee'] = $request->base_fee + ($request->additional_charges ?? 0);
    
    // Create Appointment
    $appointment = Appointment::create($validated);

    // Task 4: Link Supply Usage
    if ($request->supply_id) {
        $appointment->supplies()->attach($request->supply_id, ['quantity_used' => 1]);
        
        // Subtract from inventory
        $item = \App\Models\Inventory::find($request->supply_id);
        $item->decrement('stock_level', 1);
    }

    return redirect()->route('appointments.index')->with('success', 'Appointment scheduled and resources tracked!');
}
}