<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Baris Inspeksi - ') . $report->judul_laporan }}
            </h2>
            
            <!-- Tombol Aksi & Cetak di Header (Disembunyikan Saat Print) -->
            <div class="flex items-center gap-2 no-print">
                <a href="{{ route('reports.item.create', $report->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 shadow">
                    + Tambah Item
                </a>
                <a href="{{ route('reports.item.print', $report->id) }}" target="_blank" class="px-4 py-2 bg-green-700 text-white rounded-lg text-sm font-bold hover:bg-green-800 shadow flex items-center gap-1">
    🖨️ Cetak / Print Laporan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="itemFilter()">
        <div class="max-w-full mx-auto sm:px-4 lg:px-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-bold text-sm no-print">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- KOP SURAT / LOGO PERUSAHAAN KHUSUS CETAK (Hanya Muncul Saat Print) -->
                <div class="print-header hidden mb-6 pb-4 border-b-2 border-black">
                    <div class="flex items-center justify-between">
                        <!-- Bagian Logo & Judul Instansi/Perusahaan Pemberi Kerja -->
                        <div>
                            <h3 class="text-lg font-bold uppercase tracking-wide">{{ $report->company->nama_perusahaan ?? 'PERUSAHAAN KLIEN' }}</h3>
                            <p class="text-xs text-gray-700">Official Commissioning & Maintenance Inspection Report</p>
                        </div>
                        <!-- Tempat Logo (Bisa disesuaikan asset atau teks logo) -->
                        <div class="text-right">
                            <span class="text-xs font-bold border border-black px-2 py-1 uppercase">LOGO PERUSAHAAN</span>
                        </div>
                    </div>
                    <div class="mt-4 text-center">
                        <h1 class="text-xl font-extrabold uppercase tracking-wider">COMMISSIONING INSPECTION REPORT</h1>
                        <p class="text-sm font-semibold">{{ $report->judul_laporan }}</p>
                        <p class="text-xs text-gray-600 mt-1">Periode Pelaksanaan: {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</p>
                    </div>
                </div>

                <!-- Informasi Perusahaan & Laporan (Tampil di Layar Normal) -->
                <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg text-sm grid grid-cols-1 sm:grid-cols-2 gap-4 no-print">
                    <div>
                        <p><span class="font-bold">Perusahaan:</span> {{ $report->company->nama_perusahaan ?? '-' }}</p>
                        <p><span class="font-bold">Judul Laporan:</span> {{ $report->judul_laporan }}</p>
                    </div>
                    <div>
                        <p><span class="font-bold">Periode:</span> {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</p>
                    </div>
                </div>

                <!-- FORM FILTER BERBASIS DROPDOWN (Disembunyikan Saat Print) -->
                <div class="mb-6 no-print flex flex-col sm:flex-row items-center justify-between gap-4 bg-gray-50 p-4 rounded-lg border">
                    <div class="flex flex-col sm:flex-row gap-3 w-full">
                        <!-- Dropdown Filter Station -->
                        <div class="w-full sm:w-1/2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Filter Berdasarkan Station:</label>
                            <select x-model="selectedStation" class="w-full border-gray-300 rounded-md shadow-sm text-sm bg-white">
                                <option value="">-- Semua Station --</option>
                                <template x-for="station in uniqueStations" :key="station">
                                    <option :value="station" x-text="station"></option>
                                </template>
                            </select>
                        </div>

                        <!-- Dropdown Filter Type Gearbox -->
                        <div class="w-full sm:w-1/2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Filter Berdasarkan Type Gearbox:</label>
                            <select x-model="selectedType" class="w-full border-gray-300 rounded-md shadow-sm text-sm bg-white">
                                <option value="">-- Semua Type Gearbox --</option>
                                <template x-for="type in uniqueTypes" :key="type">
                                    <option :value="type" x-text="type"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Tombol Reset Filter -->
                    <div class="w-full sm:w-auto flex items-end">
                        <button @click="selectedStation = ''; selectedType = ''" class="w-full sm:w-auto px-4 py-2 bg-gray-300 text-gray-700 rounded-md text-sm font-bold hover:bg-gray-400">
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- TABEL ITEM INSPEKSI KOMPLIT -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-[11px]">
                        <thead>
                            <tr class="bg-gray-100 uppercase font-bold text-center text-gray-700">
                                <th class="border p-2 text-left">Deskripsi</th>
                                <th class="border p-2 text-left">Type Gearbox</th>
                                <th class="border p-2 text-left">Station</th>
                                <th class="border p-2">Serial Number</th>
                                <th class="border p-2">Ratio [i]</th>
                                <th class="border p-2">Align Out/In</th>
                                <th class="border p-2">Temp [°C]</th>
                                <th class="border p-2">Power [kW]</th>
                                <th class="border p-2">Volt [RS/ST/TR]</th>
                                <th class="border p-2">Load [A]</th>
                                <th class="border p-2 text-left">Remarks</th>
                                <th class="border p-2 no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($report->items as $item)
                                <tr class="hover:bg-gray-50" 
                                    x-show="matchesFilter('{{ $item->station ?? '' }}', '{{ $item->type_gearbox ?? '' }}')">
                                    <td class="border p-2 font-semibold">{{ $item->deskripsi ?? '-' }}</td>
                                    <td class="border p-2 text-green-800 font-semibold">{{ $item->type_gearbox ?? '-' }}</td>
                                    <td class="border p-2">{{ $item->station ?? '-' }}</td>
                                    <td class="border p-2 font-mono text-center">{{ $item->serial_number ?? '-' }}</td>
                                    <td class="border p-2 text-center font-mono">{{ $item->ratio ?? '-' }}</td>
                                    <td class="border p-2 text-center font-mono">
                                        {{ $item->alignment_output ?? '-' }} / {{ $item->alignment_input ?? '-' }}
                                    </td>
                                    <td class="border p-2 text-center font-mono">{{ $item->temp_c ?? '-' }}</td>
                                    <td class="border p-2 text-center font-mono">{{ $item->power_kw ?? '-' }}</td>
                                    <td class="border p-2 text-center font-mono">
                                        {{ $item->volt_rs ?? '-' }}/{{ $item->volt_st ?? '-' }}/{{ $item->volt_tr ?? '-' }}
                                    </td>
                                    <td class="border p-2 text-center font-mono">{{ $item->current_load_a ?? '-' }}</td>
                                    <td class="border p-2 text-gray-600 italic">{{ $item->remarks ?? '-' }}</td>
                                    <td class="border p-2 text-center no-print whitespace-nowrap">
                                        <div class="flex justify-center gap-1">
                                            <a href="{{ route('reports.item.edit', [$report->id, $item->id]) }}" class="px-2 py-1 bg-yellow-600 text-white rounded text-[10px] font-bold hover:bg-yellow-700">Edit</a>
                                            <form action="{{ route('reports.item.destroy', [$report->id, $item->id]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-[10px] font-bold hover:bg-red-700" onclick="return confirm('Yakin hapus item ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center p-6 text-gray-500 italic">Belum ada baris item inspeksi pada laporan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- TANDA TANGAN / SIGNATURE KHUSUS CETAK -->
                <div class="print-footer hidden mt-10 grid grid-cols-3 gap-4 text-center text-xs">
                    <div>
                        <p>Dibuat Oleh,</p>
                        <br><br><br>
                        <p class="font-bold underline">Teknisi / Inspector</p>
                    </div>
                    <div>
                        <p>Diperiksa Oleh,</p>
                        <br><br><br>
                        <p class="font-bold underline">Supervisor / Lead</p>
                    </div>
                    <div>
                        <p>Disetujui Oleh,</p>
                        <br><br><br>
                        <p class="font-bold underline">Client Representative</p>
                    </div>
                </div>

                <div class="mt-4 no-print">
                    <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm">Kembali ke Daftar Laporan</a>
                </div>

            </div>
        </div>
    </div>

    <!-- SCRIPT FILTER ALPINE.JS -->
    <script>
        function itemFilter() {
            return {
                selectedStation: '',
                selectedType: '',
                get uniqueStations() {
                    let items = @json($report->items->pluck('station')->unique()->values());
                    return items;
                },
                get uniqueTypes() {
                    let items = @json($report->items->pluck('type_gearbox')->unique()->values());
                    return items;
                },
                matchesFilter(station, type) {
                    let matchStation = this.selectedStation === '' || station === this.selectedStation;
                    let matchType = this.selectedType === '' || type === this.selectedType;
                    return matchStation && matchType;
                }
            }
        }
    </script>

    <!-- STYLING KHUSUS CETAK (LANDSCAPE & CLEAN PRINT DENGAN KOP SURAT) -->
    <style>
        @media print {
            .no-print { display: none !important; }
            .print-header { display: block !important; }
            .print-footer { display: grid !important; }
            body { background: white !important; padding: 0 !important; font-size: 9px !important; color: #000 !important; }
            table, th, td { border: 1px solid #000 !important; padding: 4px !important; }
            @page { size: A4 landscape; margin: 8mm; }
        }
    </style>
</x-app-layout>