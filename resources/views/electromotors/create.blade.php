<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Master Electromotor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('electromotors.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk Electromotor</label>
                            <input type="text" name="merk_motor" value="{{ old('merk_motor') }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required placeholder="Contoh: Bonfiglioli / Motive">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type Electromotor</label>
                            <input type="text" name="type_motor" value="{{ old('type_motor') }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Contoh: BN 100L 4">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Power [kW]</label>
                            <input type="text" name="power_kw" value="{{ old('power_kw') }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Contoh: 2.2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Serial Number Electromotor</label>
                            <input type="text" name="serial_motor" value="{{ old('serial_motor') }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Contoh: MOT98213">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('electromotors.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm font-bold">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-bold hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>