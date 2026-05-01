<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Doctor Management</h2>
            <a href="{{ route('doctors.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Add Doctor</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Name</th>
                            <th class="py-2">Specialization</th>
                            <th class="py-2">Fee</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctors as $doctor)
                            <tr class="border-b">
                                <td class="py-2">{{ $doctor->name }}</td>
                                <td class="py-2">{{ $doctor->specialization }}</td>
                                <td class="py-2">₱{{ number_format($doctor->base_consultation_fee, 2) }}</td>
                                <td class="py-2">
                                    <a href="{{ route('doctors.edit', $doctor->id) }}" class="text-blue-600">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>