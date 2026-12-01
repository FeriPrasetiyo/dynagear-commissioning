<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Visual Report - PT. DynaGear Pandu Surabaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        @media print {
            .no-print { display: none !important; }
            .page-break { page-break-after: always; }
            body { padding: 0; background-color: #fff; }
        }
        table, th, td { border: 1px solid #000 !important; }
    </style>
</head>
<body class="bg-gray-100 p-6 font-sans text-xs text-black" onload="window.print()">

    <!-- Tombol Navigasi Layar -->
    <div class="no-print max-w-[1000px] mx-auto mb-4 flex justify-between">
        <button onclick="window.history.back()" class="px-4 py-2 bg-gray-600 text-white font-bold rounded shadow hover:bg-gray-700">← Kembali</button>
        <button onclick="window.print()" class="px-4 py-2 bg-green-700 text-white font-bold rounded shadow hover:bg-green-800">🖨️ Cetak Dokumen</button>
    </div>

    @php
        $logoUrl = file_exists(public_path('images/logo-dynagear.png'))
            ? asset('images/logo-dynagear.png')
            : null;
    @endphp

    @forelse($report->visualReports as $visual)
        @php
            $findingsList = [];

            // Temuan 1 (selalu ditampilkan)
            $findingsList[] = [
                'number'         => 1,
                'title'          => $visual->finding_title_1 ?? 'Temuan Visual 1',
                'image'          => $visual->finding_image_1 ?? null,
                'recommendation' => $visual->recommendation_1 ?? '-',
                'placeholder'    => 'FOTO TEMUAN',
            ];

            // Temuan 2 (ditampilkan jika ada judul, foto, atau rekomendasi)
            $hasFinding2 = !empty($visual->finding_title_2) || !empty($visual->finding_image_2) || !empty($visual->recommendation_2);
            if ($hasFinding2) {
                $findingsList[] = [
                    'number'         => 2,
                    'title'          => $visual->finding_title_2 ?? 'Temuan Visual 2',
                    'image'          => $visual->finding_image_2 ?? null,
                    'recommendation' => $visual->recommendation_2 ?? '-',
                    'placeholder'    => 'FOTO TEMUAN 2',
                ];
            }

            // Temuan tambahan (> 2) dari kolom JSON extra_findings
            $extraFindings = is_array($visual->extra_findings) ? $visual->extra_findings : [];
            $nextNumber = $hasFinding2 ? 3 : 2;
            foreach ($extraFindings as $extra) {
                $title = $extra['title'] ?? null;
                $image = $extra['image'] ?? null;
                $recommendation = $extra['recommendation'] ?? null;

                if ($title || $image || $recommendation) {
                    $findingsList[] = [
                        'number'         => $nextNumber,
                        'title'          => $title ?: 'Temuan Visual ' . $nextNumber,
                        'image'          => $image,
                        'recommendation' => $recommendation ?: '-',
                        'placeholder'    => 'FOTO TEMUAN ' . $nextNumber,
                    ];
                    $nextNumber++;
                }
            }
        @endphp

        <div class="max-w-[1000px] mx-auto bg-white p-6 shadow-md border border-gray-300 mb-6 {{ !$loop->last ? 'page-break' : '' }}">

            <!-- HEADER KOP SURAT PT. DYNA GEAR PANDU SURABAYA -->
            <div class="flex items-center justify-between pb-2 border-b-2 border-black">
                <div class="w-1/5 text-center flex items-center justify-center">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}"
                             alt="Logo PT. Dyna Gear Pandu Surabaya"
                             class="max-h-16 w-auto object-contain mx-auto">
                    @else
                        <div class="font-black text-xl text-blue-900 tracking-wider border-2 border-blue-900 p-2 rounded">DGP</div>
                    @endif
                </div>
                <div class="w-4/5 text-center">
                    <h1 class="text-xl font-bold tracking-wide">PT. DYNA GEAR PANDU SURABAYA</h1>
                    <p class="text-xs font-semibold text-gray-700">Power Transmission Specialist & Industrial Gearbox Services</p>
                    <p class="text-[9px] text-gray-600">Jl. K.L Yos Sudarso KM 11.5 Komplek Pergudangan Jade City Square Blok C No. 28 J Medan - 20244</p>
                    <p class="text-[9px] text-gray-600">Telp. (061) 685 5666 / 685 7766 | Email : sales@dynagear.co.id</p>
                </div>
            </div>

            <div class="border-t-4 border-black my-2"></div>

            <!-- JUDUL LAPORAN -->
            <h2 class="text-center text-sm font-bold my-3 uppercase tracking-wide">VISUAL REPORT BONFIGLIOLI GEARBOX & GEARMOTOR</h2>

            <!-- INFORMASI CUSTOMER -->
            <div class="grid grid-cols-2 gap-4 text-[11px] mb-2 font-semibold">
                <div>
                    <div class="flex"><span class="w-24">CUSTOMER</span>: {{ optional($report->company)->nama_perusahaan ?? '-' }}</div>
                    <div class="flex"><span class="w-24">GROUP</span>: {{ optional($report->company)->group_perusahaan ?? '-' }}</div>
                </div>
                <div>
                    <div class="flex"><span class="w-20">ADDRESS</span>: {{ optional($report->company)->alamat ?? '-' }}</div>
                    <div class="flex"><span class="w-20">DATE</span>: {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</div>
                </div>
            </div>

            <!-- TABEL DATA UNIT -->
            <table class="w-full text-[11px] mb-2">
                <thead>
                    <tr class="bg-gray-200 uppercase font-bold text-center">
                        <th colspan="2" class="p-1">DATA UNIT GEARBOX & GEARMOTOR</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="w-1/2 p-2 align-top leading-relaxed">
                            <div class="flex font-bold"><span class="w-32">Application</span>: {{ $visual->application ?? '-' }}</div>
                            <br>
                            <div class="flex font-bold"><span class="w-32">Merk Gearbox</span>: {{ $visual->merk_gearbox ?? '-' }}</div>
                            <div class="flex"><span class="w-32">Type</span>: {{ $visual->type_gearbox ?? '-' }}</div>
                            <div class="flex"><span class="w-32">Ratio</span>: {{ $visual->ratio ?? '-' }}</div>
                            <div class="flex"><span class="w-32">Serial Number</span>: {{ $visual->serial_gearbox ?? '-' }}</div>
                            <br>
                            <div class="flex font-bold"><span class="w-32">Merk Electromotor</span>: {{ $visual->merk_motor ?? '-' }}</div>
                            <div class="flex"><span class="w-32">Type</span>: {{ $visual->type_motor ?? '-' }}</div>
                            <div class="flex"><span class="w-32">Power [kW]</span>: {{ $visual->power_kw ?? '-' }}</div>
                            <div class="flex"><span class="w-32">Serial Number</span>: {{ $visual->serial_motor ?? '-' }}</div>
                            <br>
                            <div class="flex font-bold"><span class="w-32">Accessories Used</span>: {{ $visual->accessories ?? '-' }}</div>
                        </td>
                        <td class="w-1/2 p-2 text-center align-middle bg-gray-50">
                            @if(!empty($visual->unit_image))
                                <img src="{{ asset('storage/' . $visual->unit_image) }}" class="max-h-52 mx-auto object-cover border border-gray-300">
                            @else
                                <div class="h-48 border border-dashed flex items-center justify-center text-gray-400">FOTO UNIT</div>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- TABEL KONDISI VISUAL & REKOMENDASI -->
            <table class="w-full text-[10px]">
                <thead>
                    <tr class="bg-gray-200 uppercase font-bold text-center">
                        <th colspan="2" class="p-1">VISUAL CONDITION & INSTALLATION RECOMMENDATION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_chunk($findingsList, 2) as $pair)
                        <tr class="align-top break-inside-avoid">
                            @foreach($pair as $finding)
                                <td class="w-1/2 p-2 border">
                                    <div class="font-bold mb-1">{{ $finding['number'] }}. {{ $finding['title'] }}</div>
                                    <div class="text-center my-2">
                                        @if(!empty($finding['image']))
                                            <img src="{{ asset('storage/' . $finding['image']) }}" class="max-h-44 mx-auto border">
                                        @else
                                            <div class="h-36 border border-dashed flex items-center justify-center text-gray-400">{{ $finding['placeholder'] }}</div>
                                        @endif
                                    </div>
                                    <div class="text-justify"><span class="font-bold">Recommendation :</span> {{ $finding['recommendation'] }}</div>
                                </td>
                            @endforeach

                            @if(count($pair) === 1)
                                <td class="w-1/2 p-2 border bg-gray-50/40"></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- TANDA TANGAN -->
            <div class="grid grid-cols-2 text-center text-[10px] mt-4 border border-black p-2 font-bold break-inside-avoid">
                <div>
                    <p>DIKERJAKAN OLEH,</p>
                    <div class="h-16 flex items-end justify-center">
                        <p class="border-t border-black px-4">
                            {{ $visual->dikerjakan_oleh_nama ?? 'Teknisi' }}<br>
                            <span class="font-normal">{{ $visual->dikerjakan_oleh_jabatan ?? 'Field Service' }}</span>
                        </p>
                    </div>
                </div>
                <div>
                    <p>DIKETAHUI & DISETUJUI OLEH</p>
                    <div class="h-16 flex items-end justify-center">
                        <p class="border-t border-black px-4">
                            {{ $visual->disetujui_oleh_nama ?? 'Supervisor' }}<br>
                            <span class="font-normal">{{ $visual->disetujui_oleh_jabatan ?? 'Client Representative' }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="text-center font-bold text-xs mt-2">
                www.dpps.co.id
            </div>
        </div>
    @empty
        <div class="max-w-[1000px] mx-auto bg-white p-6 shadow-md border border-gray-300 text-center text-gray-500">
            Belum ada data visual report untuk laporan ini.
        </div>
    @endforelse

</body>
</html>