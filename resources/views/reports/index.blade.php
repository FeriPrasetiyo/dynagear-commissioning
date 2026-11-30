<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Laporan Commissioning') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-bold">{{ session('success') }}</div>
                @endif

                <!-- KONTROL UTAMA: HANYA TAMPIL UNTUK ADMIN -->
                @if(auth()->user()->isAdmin())
                    <div class="flex flex-col xl:flex-row justify-between items-center mb-6 gap-4">
                        <div class="flex items-center gap-2 w-full xl:w-auto">
                            <a href="{{ route('reports.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md font-semibold hover:bg-blue-700 shadow whitespace-nowrap">
                                + Buat Laporan Baru
                            </a>
                        </div>

                        <!-- Form Filter, Search, dan Tanggal -->
                        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col sm:flex-row w-full xl:w-auto gap-2 items-center">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari perusahaan / judul..." class="w-full sm:w-48 border-gray-300 rounded-md shadow-sm text-sm">
                            
                            <div class="flex items-center gap-1 w-full sm:w-auto">
                                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full sm:w-auto border-gray-300 rounded-md shadow-sm text-sm" title="Dari Tanggal">
                                <span class="text-gray-500 text-xs">s/d</span>
                                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full sm:w-auto border-gray-300 rounded-md shadow-sm text-sm" title="Sampai Tanggal">
                            </div>

                            <div class="flex gap-2 w-full sm:w-auto flex-wrap">
                                <button type="submit" class="px-3 py-2 bg-gray-700 text-white rounded-md text-sm font-bold hover:bg-gray-800">
                                    Filter
                                </button>

                                @if(request('search') || request('tanggal_dari') || request('tanggal_sampai'))
                                    <a href="{{ route('reports.index') }}" class="px-3 py-2 bg-gray-300 text-gray-700 rounded-md text-sm font-bold flex items-center justify-center">Reset</a>
                                @endif
                            </div>
                        </form>
                    </div>
                @else
                    <!-- INFORMASI UNTUK USER BIASA (VIEW ONLY) -->
                    <div class="mb-6 p-3 bg-blue-50 border border-blue-200 rounded-md text-xs text-blue-800">
                        Anda masuk sebagai <strong>User (View-Only)</strong>. Data laporan di bawah ini telah dibatasi khusus untuk perusahaan yang diizinkan bagi akun Anda.
                    </div>
                @endif

                <!-- TABEL DAFTAR LAPORAN -->
                <table class="w-full border-collapse border border-gray-200 text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2 text-left">Nama Perusahaan</th>
                            <th class="border p-2 text-left">Judul Laporan</th>
                            <th class="border p-2 text-center">Tanggal</th>
                            <th class="border p-2 text-center w-60">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td class="border p-2 font-semibold">{{ $report->company->nama_perusahaan }}</td>
                                <td class="border p-2">{{ $report->judul_laporan }}</td>
                                <td class="border p-2 text-center whitespace-nowrap">{{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</td>
                                <td class="border p-2 text-center">
                                    <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                        
                                        @if(auth()->user()->isAdmin())
                                            <!-- Tombol Kelola Item (Admin Saja) -->
                                            <a href="{{ route('reports.item.index', $report->id) }}" class="px-2 py-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700">Item</a>

                                            <!-- Tombol Kelola Visual (Admin Saja) -->
                                            <a href="{{ route('reports.visual.index', $report->id) }}" class="px-2 py-1 bg-purple-600 text-white rounded text-xs font-bold">Visual Report</a>

                                            <!-- Tombol Hapus Laporan (Admin Saja) -->
                                            <form action="{{ route('reports.destroy', $report->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs font-bold hover:bg-red-700" onclick="return confirm('Hapus laporan ini beserta seluruh datanya?')" title="Hapus Laporan">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <!-- Tombol Untuk User Biasa (Hanya Lihat) -->
                                            <span class="text-xs text-gray-500 italic">View Only</span>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-6 text-gray-500 italic">Belum ada laporan commissioning yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $reports->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>