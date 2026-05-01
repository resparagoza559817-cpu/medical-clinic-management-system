<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Appointment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <strong>Whoops! Something went wrong.</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Patient Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Select Patient</label>
                            <select name="patient_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">-- Select Patient --</option>
                                @foreach($patients as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Doctor Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Select Doctor</label>
                            <select name="doctor_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">-- Select Doctor --</option>
                                @foreach($doctors as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->specialization }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Room Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Assign Room</label>
                            <select name="room_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">-- Select Room --</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Appointment Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="Pending">Pending</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>

                        <!-- Date & Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date & Time</label>
                            <input type="datetime-local" name="appointment_time" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <!-- Fees -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Base Consultation Fee (PHP)</label>
                            <input type="number" name="base_fee" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="500.00" required>
                        </div>

                        <!-- TASK 4: Medical Supply Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Consumable Supply Used</label>
                            <select name="supply_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- No Supply Used --</option>
                                @foreach(\App\Models\Inventory::all() as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->item_name }} ({{ $item->stock_level }} left)
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500 italic">Link medical supply usage to track resource consumption.</p>
                        </div>

                        <!-- Additional Charges (Optional but good for total_fee calc) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Additional Charges (Optional)</label>
                            <input type="number" name="additional_charges" step="0.01" value="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-150">
                            Confirm Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>