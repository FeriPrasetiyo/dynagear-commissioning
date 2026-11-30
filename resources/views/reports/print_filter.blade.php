<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Tabel Item Inspeksi - DPPS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; background-color: #fff; }
        }
        table, th, td { border: 1px solid #000 !important; }
    </style>
</head>
<body class="bg-gray-100 p-4 font-sans text-[10px] text-black">

    <!-- Tombol Cetak (Hilang saat diprint) -->
    <div class="no-print max-w-[1200px] mx-auto mb-4 flex justify-end">
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white font-bold rounded shadow hover:bg-blue-700 text-xs">
            🖨️ Cetak / Print PDF
        </button>
    </div>

    <div class="max-w-[1200px] mx-auto bg-white p-6 shadow-md border border-gray-300">
        
        <!-- KOP SURAT DPPS -->
        <div class="flex items-center justify-between pb-2 border-b-2 border-black">
            <div class="w-1/5 text-center">
                <div class="font-black text-xl text-blue-700 tracking-wider">DPPS</div>
            </div>
            <div class="w-4/5 text-center">
                <h1 class="text-xl font-bold tracking-wide">PT DELTA POWER PRIMA SEJAHTERA</h1>
                <p class="text-xs font-semibold text-gray-600">Power Transmission Specialist</p>
                <p class="text-[9px]">Jl. Contoh Alamat Kantor DPPS No. 28 Medan, Sumatera Utara, Indonesia</p>
                <p class="text-[9px]">Telp. (061) 123 4567 Email : sales@dpps.co.id</p>
            </div>
        </div>

        <div class="border-t-2 border-black my-2"></div>

        <h2 class="text-center text-xs font-bold my-2 uppercase tracking-wide">COMMISSIONING REPORT - ITEM INSPECTION RESULTS</h2>
        
        @if($tanggalDari || $tanggalSampai || $search)
            <p class="text-center text-[10px] mb-3 text-gray-600">
                Filter Aktif: 
                @if($search) Kata Kunci "{{ $search }}" @endif
                @if($tanggalDari && $tanggalSampai) | Periode: {{ $tanggalDari }} s/d {{ $tanggalSampai }} @endif
            </p>
        @endif

        @forelse($reports as $report)
            <!-- Info Laporan & Perusahaan -->
            <div class="mb-4 mt-6 border border-black p-2 bg-gray-50">
                <div class="flex justify-between font-bold text-xs">
                    <span>Perusahaan: {{ $report->company->nama_perusahaan }}</span>
                    <span>Periode: {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</span>
                </div>
                <div class="text-[11px] font-semibold text-gray-700 mt-0.5">Judul: {{ $report->judul_laporan }}</div>
            </div>

            <!-- TABEL INPUTAN ITEM INSPEKSI -->
            <table class="w-full border-collapse text-center align-middle mb-6">
                <thead>
                    <tr class="bg-gray-200 font-bold uppercase text-[9px]">
                        <th rowspan="2" class="border p-1 w-6">NO</th>
                        <th rowspan="2" class="border p-1">Type & Description Station</th>
                        <th rowspan="2" class="border p-1 w-20">Serial Number</th>
                        <th colspan="7" class="border p-1">GEAR TRANSMISSION INSPECTION RESULTS</th>
                        <th colspan="5" class="border p-1">INDUCTION MOTOR INSPECTION RESULTS</th>
                        <th rowspan="2" class="border p-1 w-28">Remarks / Catatan</th>
                    </tr>
                    <tr class="bg-gray-100 font-bold text-[9px]">
                        <th class="border p-1">Ratio [i]</th>
                        <th class="border p-1">Align Out</th>
                        <th class="border p-1">Align In</th>
                        <th class="border p-1">Temp [°C]</th>
                        <th class="border p-1">Oil [L]</th>
                        <th class="border p-1">Acc Out</th>
                        <th class="border p-1">Acc In</th>
                        <th class="border p-1">Power [kW]</th>
                        <th class="border p-1">Volt RS</th>
                        <th class="border p-1">Volt ST</th>
                        <th class="border p-1">Volt TR</th>
                        <th class="border p-1">Current [A]</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($report->items as $item)
                        <tr>
                            <td class="border p-1 font-bold">{{ $loop->iteration }}</td>
                            <td class="border p-1 text-left font-semibold">{{ $item->station_description }}</td>
                            <td class="border p-1">{{ $item->serial_number }}</td>
                            <td class="border p-1">{{ $item->ratio }}</td>
                            <td class="border p-1">{{ $item->alignment_output }}</td>
                            <td class="border p-1">{{ $item->alignment_input }}</td>
                            <td class="border p-1">{{ $item->temp_c }}</td>
                            <td class="border p-1">{{ $item->oil_qty_l }}</td>
                            <td class="border p-1">{{ $item->acc_output }}</td>
                            <td class="border p-1">{{ $item->acc_input }}</td>
                            <td class="border p-1">{{ $item->power_kw }}</td>
                            <td class="border p-1">{{ $item->volt_rs }}</td>
                            <td class="border p-1">{{ $item->volt_st }}</td>
                            <td class="border p-1">{{ $item->volt_tr }}</td>
                            <td class="border p-1">{{ $item->current_load_a }}</td>
                            <td class="border p-1 text-left">{{ $item->remarks }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="border p-3 text-center text-gray-500 italic">Belum ada baris item inspeksi yang diinput untuk laporan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @empty
            <div class="text-center p-8 text-gray-500 border border-dashed border-gray-400 mt-4">
                Tidak ada data laporan commissioning yang sesuai dengan filter yang dipilih.
            </div>
        @endforelse

        <div class="text-center font-bold text-[10px] mt-8 pt-2 border-t border-gray-400">
            www.dpps.co.id
        </div>
    </div>

</body>
</html>