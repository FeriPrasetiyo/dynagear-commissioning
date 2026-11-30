<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Commissioning Report - DPPS') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- KARTU STATISTIK / METRIK -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-600">
                    <div class="text-gray-500 text-xs font-bold uppercase">Total Laporan</div>
                    <div class="text-2xl font-black text-gray-800 mt-1">
                        {{ \App\Models\CommissioningReport::count() }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-emerald-600">
                    <div class="text-gray-500 text-xs font-bold uppercase">Total Perusahaan / Client</div>
                    <div class="text-2xl font-black text-gray-800 mt-1">
                        {{ \App\Models\Company::count() }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-600">
                    <div class="text-gray-500 text-xs font-bold uppercase">Total Item Inspeksi</div>
                    <div class="text-2xl font-black text-gray-800 mt-1">
                        {{ \App\Models\ReportItem::count() }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-600">
                    <div class="text-gray-500 text-xs font-bold uppercase">Total Visual Report Unit</div>
                    <div class="text-2xl font-black text-gray-800 mt-1">
                        {{ \App\Models\VisualReport::count() }}
                    </div>
                </div>
            </div>

            <!-- MENU AKSI CEPAT -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                <h3 class="font-bold text-gray-700 text-sm mb-4 uppercase tracking-wider">Aksi Cepat & Navigasi</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('reports.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-bold hover:bg-blue-700 shadow">
                        + Buat Laporan Baru
                    </a>
                    <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded-md text-sm font-bold hover:bg-gray-800 shadow">
                        📁 Kelola Daftar Laporan
                    </a>
                    <a href="{{ route('companies.index') }}" class="px-4 py-2 bg-emerald-700 text-white rounded-md text-sm font-bold hover:bg-emerald-800 shadow">
                        🏢 Kelola Perusahaan
                    </a>
                </div>
            </div>

            <!-- TABEL LAPORAN TERBARU -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-gray-700 text-sm mb-4 uppercase tracking-wider">5 Laporan Commissioning Terbaru</h3>
                
                <table class="w-full border-collapse border border-gray-200 text-sm">
                    <thead>
                        <tr class="bg-gray-100 font-bold">
                            <th class="border p-2 text-left">Nama Perusahaan</th>
                            <th class="border p-2 text-left">Judul Laporan</th>
                            <th class="border p-2 text-center">Tanggal Pelaksanaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (\App\Models\CommissioningReport::with('company')->latest()->take(5)->get() as $report)
                            <tr>
                                <td class="border p-2 font-semibold">{{ $report->company->nama_perusahaan ?? '-' }}</td>
                                <td class="border p-2">{{ $report->judul_laporan }}</td>
                                <td class="border p-2 text-center">{{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center p-4 text-gray-500 italic">Belum ada data laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>