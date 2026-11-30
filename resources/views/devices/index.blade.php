<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Perangkat / Equipment & Spesifikasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- BARIS ATAS: TOMBOL TAMBAH & FORM FILTER/PENCARIAN -->
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <div>
                        <a href="{{ route('devices.create') }}" class="px-4 py-2 bg-green-700 text-white rounded-md text-sm font-bold hover:bg-green-800 shadow">
                            + Tambah Perangkat
                        </a>
                    </div>

                    <!-- Form Pencarian / Filter -->
                    <form action="{{ route('devices.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, deskripsi, lokasi..." class="w-full sm:w-64 border-gray-300 rounded-md shadow-sm text-sm">
                        <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-md text-sm font-bold hover:bg-gray-800">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('devices.index') }}" class="px-3 py-2 bg-gray-300 text-gray-700 rounded-md text-sm font-bold flex items-center justify-center">Reset</a>
                        @endif
                    </form>
                </div>

                <!-- TABEL DATA PERANGKAT KOMPLIT -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-gray-100 uppercase text-[11px] text-gray-700">
                                <th class="border p-2 text-left">Kode / Serial</th>
                                <th class="border p-2 text-left">Deskripsi Unit</th>
                                <th class="border p-2 text-left">Type Gearbox</th>
                                <th class="border p-2 text-center">Ratio [ i ]</th>
                                <th class="border p-2 text-center">Power [ kW ]</th>
                                <th class="border p-2 text-left">Accessories</th>
                                <th class="border p-2 text-left">Lokasi Station</th>
                                <th class="border p-2 text-center">Status</th>
                                <th class="border p-2 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($devices as $device)
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- Kode / Serial -->
                                    <td class="border p-2 font-mono font-semibold text-gray-900">
                                        {{ $device->kode_perangkat }}
                                    </td>
                                    
                                    <!-- Deskripsi -->
                                    <td class="border p-2 font-medium text-gray-800">
                                        {{ $device->nama_perangkat ?? '-' }}
                                    </td>
                                    
                                    <!-- Type Gearbox -->
                                    <td class="border p-2 font-semibold text-green-800">
                                        {{ $device->kategori ?? '-' }}
                                    </td>

                                    <!-- Ratio -->
                                    <td class="border p-2 text-center font-mono">
                                        {{ $device->ratio ?? '-' }}
                                    </td>

                                    <!-- Power kW -->
                                    <td class="border p-2 text-center font-mono">
                                        {{ $device->power_kw ? $device->power_kw . ' kW' : '-' }}
                                    </td>

                                    <!-- Accessories -->
                                    <td class="border p-2 text-gray-600 italic">
                                        {{ $device->accessories ?? '-' }}
                                    </td>
                                    
                                    <!-- Lokasi -->
                                    <td class="border p-2 text-gray-700">
                                        {{ $device->lokasi ?? '-' }}
                                    </td>
                                    
                                    <!-- Status -->
                                    <td class="border p-2 text-center">
                                        <span class="px-2 py-1 text-[10px] sm:text-xs font-bold rounded uppercase 
                                            {{ $device->status == 'baik' ? 'bg-green-100 text-green-800' : ($device->status == 'rusak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ $device->status ?? 'Baik' }}
                                        </span>
                                    </td>
                                    
                                    <!-- Aksi -->
                                    <td class="border p-2 text-center">
                                        <div class="flex justify-center gap-1">
                                            <a href="{{ route('devices.edit', $device->id) }}" class="px-2 py-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700">Edit</a>
                                            <form action="{{ route('devices.destroy', $device->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs font-bold hover:bg-red-700" onclick="return confirm('Yakin hapus perangkat ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center p-6 text-gray-500 italic">Belum ada data perangkat yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-4">
                    {{ $devices->withQueryString()->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>