<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Visual Report - {{ $visual->application }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print { .no-print { display: none; } body { padding: 0; background-color: #fff; } }
        table, th, td { border: 1px solid #000 !important; }
    </style>
</head>
<body class="bg-gray-100 p-6 font-sans text-xs text-black">

    <div class="no-print mb-4 flex justify-end">
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white font-bold rounded shadow hover:bg-blue-700">
            Cetak / Print PDF
        </button>
    </div>

    <div class="max-w-[1000px] mx-auto bg-white p-6 shadow-md border border-gray-300">
        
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
        <h2 class="text-center text-sm font-bold my-3 uppercase tracking-wide">VISUAL REPORT BONFIGLIOLI GEARBOX & GEARMOTOR</h2>

        <!-- INFORMASI CUSTOMER -->
        <div class="grid grid-cols-2 gap-4 text-[11px] mb-2 font-semibold">
            <div>
                <div class="flex"><span class="w-24">CUSTOMER</span>: {{ $visual->commissioningReport->company->nama_perusahaan }}</div>
                <div class="flex"><span class="w-24">GROUP</span>: {{ $visual->commissioningReport->company->group_perusahaan ?? '-' }}</div>
            </div>
            <div>
                <div class="flex"><span class="w-20">ADDRESS</span>: {{ $visual->commissioningReport->company->alamat }}</div>
                <div class="flex"><span class="w-20">DATE</span>: {{ $visual->commissioningReport->tanggal_mulai }} s/d {{ $visual->commissioningReport->tanggal_selesai }}</div>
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
                        <div class="flex font-bold"><span class="w-32">Application</span>: {{ $visual->application }}</div>
                        <br>
                        <div class="flex font-bold"><span class="w-32">Merk Gearbox</span>: {{ $visual->merk_gearbox }}</div>
                        <div class="flex"><span class="w-32">Type</span>: {{ $visual->type_gearbox }}</div>
                        <div class="flex"><span class="w-32">Ratio</span>: {{ $visual->ratio }}</div>
                        <div class="flex"><span class="w-32">Serial Number</span>: {{ $visual->serial_gearbox }}</div>
                        <br>
                        <div class="flex font-bold"><span class="w-32">Merk Electromotor</span>: {{ $visual->merk_motor }}</div>
                        <div class="flex"><span class="w-32">Type</span>: {{ $visual->type_motor }}</div>
                        <div class="flex"><span class="w-32">Power [kW]</span>: {{ $visual->power_kw }}</div>
                        <div class="flex"><span class="w-32">Serial Number</span>: {{ $visual->serial_motor }}</div>
                        <br>
                        <div class="flex font-bold"><span class="w-32">Accessories Used</span>: {{ $visual->accessories }}</div>
                    </td>
                    <td class="w-1/2 p-2 text-center align-middle bg-gray-50">
                        @if($visual->unit_image)
                            <img src="{{ asset('storage/' . $visual->unit_image) }}" class="max-h-52 mx-auto object-cover border border-gray-300">
                        @else
                            <div class="h-48 border border-dashed flex items-center justify-center text-gray-400">FOTO UNIT GOES HERE</div>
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
                <tr class="align-top">
                    <td class="w-1/2 p-2 border">
                        <div class="font-bold mb-1">1. {{ $visual->finding_title_1 ?? 'Temuan Visual 1' }}</div>
                        <div class="text-center my-2">
                            @if($visual->finding_image_1)
                                <img src="{{ asset('storage/' . $visual->finding_image_1) }}" class="max-h-44 mx-auto border">
                            @else
                                <div class="h-36 border border-dashed flex items-center justify-center text-gray-400">FOTO TEMUAN</div>
                            @endif
                        </div>
                        <div class="text-justify"><span class="font-bold">Recommendation :</span> {{ $visual->recommendation_1 }}</div>
                    </td>
                    <td class="w-1/2 p-2 border">
                        <div class="font-bold mb-1">2. -</div>
                        <div class="h-36 border border-dashed flex items-center justify-center text-gray-400 my-2">FOTO TEMUAN 2</div>
                        <div><span class="font-bold">Recommendation :</span> -</div>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- TANDA TANGAN (SIGNATURES) -->
        <div class="grid grid-cols-2 text-center text-[10px] mt-4 border border-black p-2 font-bold">
    <div>
        <p>DIKERJAKAN OLEH,</p>
        <div class="h-16 flex items-end justify-center">
            <p class="border-t border-black px-4">
                {{ $visual->dikerjakan_oleh_nama }}<br>
                <span class="font-normal">{{ $visual->dikerjakan_oleh_jabatan }}</span>
            </p>
        </div>
    </div>
    <div>
        <p>DIKETAHUI & DISETUJUI OLEH</p>
        <div class="h-16 flex items-end justify-center">
            <p class="border-t border-black px-4">
                {{ $visual->disetujui_oleh_nama }}<br>
                <span class="font-normal">{{ $visual->disetujui_oleh_jabatan }}</span>
            </p>
        </div>
    </div>
</div>

        <div class="text-center font-bold text-xs mt-2">
            www.dpps.co.id
        </div>
    </div>

</body>
</html>