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
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_time' => 'required|date|after:now',
            'base_fee' => 'required|numeric',
            'additional_charges' => 'nullable|numeric',
            'status' => 'required|in:Pending,Confirmed,Ongoing,Completed,Cancelled',
        ]);

        // 1. Double-Booking Check: Ensure doctor is not already booked at this exact time
        $isBooked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_time', $request->appointment_time)
            ->where('status', '!=', 'Cancelled')
            ->exists();

        if ($isBooked) {
            return back()->withErrors(['appointment_time' => 'This doctor is already booked for this timeslot.']);
        }

        // 2. Fee Calculation: (Base + Additional)
        $validated['total_fee'] = $request->base_fee + ($request->additional_charges ?? 0);
        
        Appointment::create($validated);

        return redirect()->route('appointments.index')->with('success', 'Appointment successfully scheduled!');
    }
}