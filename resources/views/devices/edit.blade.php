<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Perangkat / Equipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 p-6 sm:p-8">
                
                <form action="{{ route('devices.update', $device->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Kode Perangkat / Serial Number</label>
                        <input type="text" name="kode_perangkat" value="{{ old('kode_perangkat', $device->kode_perangkat) }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Deskripsi</label>
                        <input type="text" name="nama_perangkat" value="{{ old('nama_perangkat', $device->nama_perangkat) }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Type Gearbox</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $device->kategori) }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Lokasi Station</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi', $device->lokasi) }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Status Perangkat</label>
                        <select name="status" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" required>
                            <option value="baik" {{ $device->status == 'baik' ? 'selected' : '' }}>Baik (Operational)</option>
                            <option value="maintenance" {{ $device->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="rusak" {{ $device->status == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <!-- Spesifikasi Tambahan -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-gray-100">
                        <div>
                            <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Ratio Bawaan [ i ]</label>
                            <input type="text" name="ratio" value="{{ old('ratio', $device->ratio ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Power [ kW ]</label>
                            <input type="text" name="power_kw" value="{{ old('power_kw', $device->power_kw ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold text-xs sm:text-sm mb-1">Accessories</label>
                            <input type="text" name="accessories" value="{{ old('accessories', $device->accessories ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('devices.index') }}" class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg text-sm font-bold hover:bg-gray-300 transition">Batal</a>
                        <button type="submit" class="px-6 py-2.5 bg-green-700 text-white rounded-lg text-sm font-bold hover:bg-green-800 shadow transition">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>