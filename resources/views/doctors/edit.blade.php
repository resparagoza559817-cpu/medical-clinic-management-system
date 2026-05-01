<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Doctor: {{ $doctor->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-4">
                        <input type="text" name="name" value="{{ $doctor->name }}" class="border-gray-300 rounded-md" required>
                        <input type="text" name="specialization" value="{{ $doctor->specialization }}" class="border-gray-300 rounded-md" required>
                        <input type="text" name="contact_number" value="{{ $doctor->contact_number }}" class="border-gray-300 rounded-md" required>
                        <input type="number" name="base_consultation_fee" value="{{ $doctor->base_consultation_fee }}" class="border-gray-300 rounded-md" required>
                        <button type="submit" class="bg-blue-700 text-white p-2 rounded">Update Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>