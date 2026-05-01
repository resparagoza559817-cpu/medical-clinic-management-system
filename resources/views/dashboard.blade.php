<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medical Clinic Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Daily Appointments Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Appointments</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $appointmentCount }}
                    </div>
                </div>

                <!-- Available Doctors Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Available Doctors</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $doctorCount }}
                    </div>
                </div>

                <!-- Low Stock Alerts Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Low Stock Alerts</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $lowStockCount }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>