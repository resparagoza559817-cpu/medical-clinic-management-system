<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Book Appointment</h2></x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium">Select Patient</label>
                        <select name="patient_id" class="w-full border-gray-300 rounded-md">
                            @foreach($patients as $p) <option value="{{ $p->id }}">{{ $p->name }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Select Doctor</label>
                        <select name="doctor_id" class="w-full border-gray-300 rounded-md">
                            @foreach($doctors as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Date & Time</label>
                        <input type="datetime-local" name="appointment_time" class="w-full border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Base Consultation Fee (PHP)</label>
                        <input type="number" name="base_fee" step="0.01" class="w-full border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Additional Charges</label>
                        <input type="number" name="additional_charges" step="0.01" value="0" class="w-full border-gray-300 rounded-md">
                    </div>
                </div>
                <button type="submit" class="mt-6 bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">Confirm Booking</button>
            </form>
        </div>
    </div>
</x-app-layout>