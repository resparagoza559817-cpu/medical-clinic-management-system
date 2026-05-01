<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Appointment Schedule</h2>
            <a href="{{ route('appointments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700">Book New Appointment</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <th class="p-4 border-b">Patient</th>
                            <th class="p-4 border-b">Doctor</th>
                            <th class="p-4 border-b">Date & Time</th>
                            <th class="p-4 border-b">Total Fee (PHP)</th>
                            <th class="p-4 border-b">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        @foreach($appointments as $appointment)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 border-b font-bold">{{ $appointment->patient->name }}</td>
                            <td class="p-4 border-b">{{ $appointment->doctor->name }}</td>
                            <td class="p-4 border-b">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('M d, Y h:i A') }}</td>
                            <td class="p-4 border-b">₱{{ number_format($appointment->total_fee, 2) }}</td>
                            <td class="p-4 border-b">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                    {{ $appointment->status == 'Confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $appointment->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>