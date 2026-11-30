<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Electromotor & Spesifikasi') }}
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
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('electromotors.create') }}" class="px-4 py-2 bg-green-700 text-white rounded-md text-sm font-bold hover:bg-green-800 shadow">
                            + Tambah Electromotor
                        </a>
                    </div>

                    <!-- Form Pencarian / Filter -->
                    <form action="{{ route('electromotors.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                        <input type="text" name="search" value="{{ request('search', $search ?? '') }}" placeholder="Cari merk, type, power, serial..." class="w-full sm:w-64 border-gray-300 rounded-md shadow-sm text-sm">
                        <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-md text-sm font-bold hover:bg-gray-800">
                            Cari
                        </button>
                        @if(request('search') || !empty($search))
                            <a href="{{ route('electromotors.index') }}" class="px-3 py-2 bg-gray-300 text-gray-700 rounded-md text-sm font-bold flex items-center justify-center">Reset</a>
                        @endif
                    </form>
                </div>

                <!-- TABEL DATA ELECTROMOTOR -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200 text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-gray-100 uppercase text-[11px] text-gray-700">
                                <th class="border p-2 text-center w-12">No</th>
                                <th class="border p-2 text-left">Merk Electromotor</th>
                                <th class="border p-2 text-left">Type Electromotor</th>
                                <th class="border p-2 text-center">Power [ kW ]</th>
                                <th class="border p-2 text-left">Serial Number</th>
                                <th class="border p-2 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($electromotors as $index => $motor)
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- No -->
                                    <td class="border p-2 text-center font-mono text-gray-700">
                                        {{ $electromotors->firstItem() + $index }}
                                    </td>

                                    <!-- Merk Motor -->
                                    <td class="border p-2 font-semibold text-gray-900">
                                        {{ $motor->merk_motor }}
                                    </td>

                                    <!-- Type Motor -->
                                    <td class="border p-2 font-semibold text-green-800">
                                        {{ $motor->type_motor ?? '-' }}
                                    </td>

                                    <!-- Power kW -->
                                    <td class="border p-2 text-center font-mono">
                                        {{ $motor->power_kw ? $motor->power_kw . ' kW' : '-' }}
                                    </td>

                                    <!-- Serial Number -->
                                    <td class="border p-2 font-mono text-gray-700">
                                        {{ $motor->serial_motor ?? '-' }}
                                    </td>

                                    <!-- Aksi -->
                                    <td class="border p-2 text-center">
                                        <div class="flex justify-center gap-1">
                                            <a href="{{ route('electromotors.edit', $motor->id) }}" class="px-2 py-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700">Edit</a>
                                            <form action="{{ route('electromotors.destroy', $motor->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs font-bold hover:bg-red-700" onclick="return confirm('Yakin hapus data electromotor ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-6 text-gray-500 italic">Belum ada data electromotor yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-4">
                    {{ $electromotors->withQueryString()->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>