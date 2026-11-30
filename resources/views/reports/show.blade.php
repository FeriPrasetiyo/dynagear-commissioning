<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Commissioning - {{ $report->company->nama_perusahaan }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Mengatur orientasi cetak ke Landscape dan menghilangkan header/footer browser */
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; background-color: #fff; }
            .print-container { border: none !important; shadow: none !important; padding: 0 !important; }
        }
        table, th, td { border: 1px solid #000 !important; }
    </style>
</head>
<body class="bg-gray-100 p-6 font-sans text-xs text-black">

    <!-- Tombol Cetak (Sembunyi saat diprint) -->
    <div class="no-print max-w-[1100px] mx-auto mb-4 flex justify-end">
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white font-bold rounded shadow hover:bg-blue-700 transition">
            Cetak / Print PDF
        </button>
    </div>

    <div class="print-container max-w-[1100px] mx-auto bg-white p-6 shadow-md border border-gray-300">
        
        <!-- HEADER KOP SURAT -->
        <div class="flex items-center justify-between pb-2 border-b-2 border-black">
            <div class="w-1/5 text-center">
                <div class="font-black text-xl text-green-700 tracking-wider">Dynagear Pandu Surabaya</div>
            </div>
            <div class="w-4/5 text-center">
                <h1 class="text-2xl font-bold tracking-wide">PT Dynagear Pandu Surabaya</h1>
                <p class="text-sm font-semibold text-gray-600">Power Transmission Specialist</p>
                <p class="text-[10px]">Jl. K.L Yos Sudarso KM 11.5 Komplek Pergudangan Jade City Square Blok C No. 28 J Medan - 20244, Sumatera Utara, Indonesia</p>
                <p class="text-[10px]">Telp. (061) 685 5666 / 685 7766 Email : sales@delitech.co.id</p>
            </div>
        </div>

        <div class="border-t-4 border-black my-1"></div>

        <!-- JUDUL LAPORAN -->
        <h2 class="text-center text-sm font-bold my-3 uppercase tracking-wide">{{ $report->judul_laporan }}</h2>

        <!-- INFORMASI CUSTOMER -->
        <div class="grid grid-cols-2 gap-4 text-[11px] mb-3 font-semibold">
            <div>
                <div class="flex"><span class="w-24">CUSTOMER</span>: {{ $report->company->nama_perusahaan }}</div>
                <div class="flex"><span class="w-24">GROUP</span>: {{ $report->company->group_perusahaan ?? '-' }}</div>
            </div>
            <div>
                <div class="flex"><span class="w-20">ADDRESS</span>: {{ $report->company->alamat }}</div>
                <div class="flex"><span class="w-20">DATE</span>: {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</div>
            </div>
        </div>

        <!-- TABEL INSPEKSI -->
        <table class="w-full border-collapse text-center align-middle text-[10px]">
            <thead>
                <tr class="bg-gray-100 font-bold uppercase">
                    <th rowspan="3" class="w-6 p-1">NO</th>
                    <th rowspan="3" class="p-1">TYPE & DESCRIPTION STATION</th>
                    <th rowspan="3" class="p-1">SERIAL NUMBER</th>
                    <th colspan="7" class="p-1">TRANSMISSION GEAR INSPECTION RESULTS</th>
                    <th colspan="5" class="p-1">INDUCTION MOTOR INSPECTION RESULTS</th>
                    <th rowspan="3" class="p-1 w-44">REMARKS</th>
                </tr>
                <tr class="bg-gray-100 font-bold uppercase">
                    <th rowspan="2" class="p-1">Ratio<br>[ i ]</th>
                    <th colspan="2" class="p-1">Alignment Conditions</th>
                    <th rowspan="2" class="p-1">Temp.<br>[ °C ]</th>
                    <th rowspan="2" class="p-1">Oil Qty<br>[ L ]</th>
                    <th colspan="2" class="p-1">Accesories Used</th>
                    <th rowspan="2" class="p-1">Power<br>[ kW ]</th>
                    <th colspan="3" class="p-1">Input Voltage [ V ]</th>
                    <th rowspan="1" class="p-1">Current [ A ]</th>
                </tr>
                <tr class="bg-gray-100 font-bold uppercase">
                    <th class="p-1">Output</th>
                    <th class="p-1">Input</th>
                    <th class="p-1">Output</th>
                    <th class="p-1">Input</th>
                    <th class="p-1">[ RS ]</th>
                    <th class="p-1">[ ST ]</th>
                    <th class="p-1">[ TR ]</th>
                    <th class="p-1">Load</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report->items as $item)
                    <tr>
                        <td class="p-1 text-center font-bold">{{ $loop->iteration }}</td>
                        <td class="p-1 text-left font-semibold">{{ $item->station_description }}</td>
                        <td class="p-1 font-mono">{{ $item->serial_number }}</td>
                        <td class="p-1">{{ $item->ratio ?? '-' }}</td>
                        <td class="p-1">{{ $item->alignment_output ?? '-' }}</td>
                        <td class="p-1">{{ $item->alignment_input ?? '-' }}</td>
                        <td class="p-1">{{ $item->temp_c ?? '-' }}</td>
                        <td class="p-1">{{ $item->oil_qty_l ?? '-' }}</td>
                        <td class="p-1">{{ $item->acc_output ?? '-' }}</td>
                        <td class="p-1">{{ $item->acc_input ?? '-' }}</td>
                        <td class="p-1">{{ $item->power_kw ?? '-' }}</td>
                        <td class="p-1">{{ $item->volt_rs ?? '-' }}</td>
                        <td class="p-1">{{ $item->volt_st ?? '-' }}</td>
                        <td class="p-1">{{ $item->volt_tr ?? '-' }}</td>
                        <td class="p-1">{{ $item->current_load_a ?? '-' }}</td>
                        <td class="p-1 text-left whitespace-pre-line">{{ $item->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="16" class="p-4 text-center text-gray-500">
                            Belum ada baris data inspeksi. Klik tombol <strong>+ Item</strong> pada dashboard untuk menambahkan data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- TANDA TANGAN (SIGNATURES) -->
        <div class="grid grid-cols-2 text-center text-[10px] mt-6 border border-black p-2 font-bold">
            <div>
                <p>DIKERJAKAN OLEH,</p>
                <div class="h-16 flex items-end justify-center">
                    <p class="border-t border-black px-4">
                        {{ $report->visualReports->first()->dikerjakan_oleh_nama ?? 'Nino Wananda' }}<br>
                        <span class="font-normal">{{ $report->visualReports->first()->dikerjakan_oleh_jabatan ?? 'Product Support' }}</span>
                    </p>
                </div>
            </div>
            <div>
                <p>DIKETAHUI & DISETUJUI OLEH</p>
                <div class="h-16 flex items-end justify-center">
                    <p class="border-t border-black px-4">
                        {{ $report->visualReports->first()->disetujui_oleh_nama ?? 'Agus Rianto' }}<br>
                        <span class="font-normal">{{ $report->visualReports->first()->disetujui_oleh_jabatan ?? 'Mill Manager' }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center font-bold text-xs mt-3">
            www.dpps.co.id
        </div>
    </div>

</body>
</html>