<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the patients.
     */
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new patient.
     */
    public function create()
    {
        // This is the missing method that caused your error!
        return view('patients.create');
    }

    /**
     * Store a newly created patient in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming data from create.blade.php
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
        ]);

        // 2. Save the patient to the database
        Patient::create($validated);

        // 3. Go back to the directory with a success message
        return redirect()->route('patients.index')->with('success', 'Patient registered successfully!');
    }

    /**
     * Show the form for editing the specified patient.
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified patient in the database.
     */
    public function update(Request $request, Patient $patient)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'contact_number' => 'required|string|max:20',
        'category' => 'required|string',
    ]);

    $patient->update($validated);

    return redirect()->route('patients.index')->with('success', 'Profile updated successfully!');
}
    /**
     * Remove the specified patient from the database.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient record deleted.');
    }
}