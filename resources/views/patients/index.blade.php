<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Patient Directory') }}</h2>
            <a href="{{ route('patients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700">+ Register Patient</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <th class="p-4 border-b">Patient Name</th>
                            <th class="p-4 border-b">Category</th>
                            <th class="p-4 border-b">Appointments</th>
                            <th class="p-4 border-b">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        @foreach($patients as $patient)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 border-b">
                                <div class="font-bold text-gray-900">{{ $patient->name }}</div>
                                <div class="text-xs text-gray-500">{{ $patient->email }}</div>
                            </td>
                            <td class="p-4 border-b">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">{{ $patient->category }}</span>
                            </td>
                            <td class="p-4 border-b">{{ $patient->appointments_count }}</td>
                            <td class="p-4 border-b">
                                <a href="{{ route('patients.edit', $patient->id) }}" class="text-blue-600 font-bold hover:underline">Edit Profile</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>