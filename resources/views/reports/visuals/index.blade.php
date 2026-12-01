<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Visual Report - ') . $report->judul_laporan }}
            </h2>
            
            <div class="flex items-center gap-2 no-print">
                <a href="{{ route('reports.visual.create', $report->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 shadow">
                    + Tambah Visual Report
                </a>
                <a href="{{ route('reports.visual.print', $report->id) }}" target="_blank" class="px-4 py-2 bg-green-700 text-white rounded-lg text-sm font-bold hover:bg-green-800 shadow flex items-center gap-1">
                    🖨️ Cetak / Print Visual 
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-4 lg:px-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Informasi Laporan -->
                <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg text-sm grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p><span class="font-bold">Perusahaan:</span> {{ $report->company->nama_perusahaan ?? '-' }}</p>
                        <p><span class="font-bold">Judul Laporan:</span> {{ $report->judul_laporan }}</p>
                    </div>
                    <div>
                        <p><span class="font-bold">Periode:</span> {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</p>
                    </div>
                </div>

                <!-- Form Filter Pencarian -->
                <form method="GET" action="{{ route('reports.visual.index', $report->id) }}" class="mb-6 flex flex-col sm:flex-row gap-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="🔍 Cari berdasarkan Application, Merk, atau Serial..." class="w-full sm:w-1/3 border-gray-300 rounded-md shadow-sm text-xs">
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-bold hover:bg-gray-700 shadow">Filter</button>
                        <a href="{{ route('reports.visual.index', $report->id) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md text-xs font-bold hover:bg-gray-400 flex items-center">Reset</a>
                    </div>
                </form>

                <!-- Tabel Daftar Visual -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-xs">
                        <thead>
                            <tr class="bg-gray-100 uppercase font-bold text-center text-gray-700">
                                <th class="border p-2">Application & Aksesoris</th>
                                <th class="border p-2">Gearbox Spec</th>
                                <th class="border p-2">Electromotor Spec</th>
                                <th class="border p-2">Temuan & Rekomendasi</th>
                                <th class="border p-2">Foto Unit</th>
                                <th class="border p-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($visualReports as $visual)
                                @php
                                    $allFindings = [];
                                    $counter = 1;

                                    if (!empty($visual->finding_title_1) || !empty($visual->recommendation_1) || !empty($visual->finding_image_1)) {
                                        $allFindings[] = [
                                            'no' => $counter++,
                                            'title' => $visual->finding_title_1 ?: 'Temuan Visual 1',
                                            'recommendation' => $visual->recommendation_1 ?? '-',
                                        ];
                                    }

                                    if (!empty($visual->finding_title_2) || !empty($visual->recommendation_2) || !empty($visual->finding_image_2)) {
                                        $allFindings[] = [
                                            'no' => $counter++,
                                            'title' => $visual->finding_title_2 ?: 'Temuan Visual 2',
                                            'recommendation' => $visual->recommendation_2 ?? '-',
                                        ];
                                    }

                                    $extraFindings = is_array($visual->extra_findings) ? $visual->extra_findings : [];
                                    foreach ($extraFindings as $extra) {
                                        $title = $extra['title'] ?? null;
                                        $rec = $extra['recommendation'] ?? null;
                                        $img = $extra['image'] ?? null;

                                        if ($title || $rec || $img) {
                                            $allFindings[] = [
                                                'no' => $counter++,
                                                'title' => $title ?: 'Temuan Visual ' . ($counter - 1),
                                                'recommendation' => $rec ?? '-',
                                            ];
                                        }
                                    }
                                @endphp
                                <tr class="hover:bg-gray-50 align-top">
                                    <td class="border p-2">
                                        <div class="font-bold text-blue-900">{{ $visual->application ?? '-' }}</div>
                                        <div class="text-gray-500 text-[10px]">Acc: {{ $visual->accessories ?? '-' }}</div>
                                    </td>
                                    <td class="border p-2">
                                        <div><span class="font-semibold">Merk:</span> {{ $visual->merk_gearbox ?? '-' }}</div>
                                        <div><span class="font-semibold">Type:</span> {{ $visual->type_gearbox ?? '-' }}</div>
                                        <div><span class="font-semibold">Ratio:</span> {{ $visual->ratio ?? '-' }}</div>
                                        <div><span class="font-semibold">SN:</span> <span class="font-mono">{{ $visual->serial_gearbox ?? '-' }}</span></div>
                                    </td>
                                    <td class="border p-2">
                                        <div><span class="font-semibold">Merk:</span> {{ $visual->merk_motor ?? '-' }}</div>
                                        <div><span class="font-semibold">Type:</span> {{ $visual->type_motor ?? '-' }}</div>
                                        <div><span class="font-semibold">Power:</span> {{ $visual->power_kw ? $visual->power_kw . ' kW' : '-' }}</div>
                                        <div><span class="font-semibold">SN:</span> <span class="font-mono">{{ $visual->serial_motor ?? '-' }}</span></div>
                                    </td>
                                    <td class="border p-2">
                                        @forelse ($allFindings as $finding)
                                            <div class="mb-1">
                                                <span class="font-bold text-gray-700">{{ $finding['no'] }}.</span> {{ $finding['title'] }}
                                            </div>
                                            <div class="text-gray-500 text-[10px] {{ !$loop->last ? 'mb-2' : '' }}">
                                                Rec: {{ Str::limit($finding['recommendation'], 50) }}
                                            </div>
                                        @empty
                                            <div class="mb-1"><span class="font-bold text-gray-700">1.</span> -</div>
                                            <div class="text-gray-500 text-[10px]">Rec: -</div>
                                        @endforelse
                                    </td>
                                    <td class="border p-2 text-center align-middle">
                                        @if($visual->unit_image)
                                            <img src="{{ asset('storage/' . $visual->unit_image) }}" class="h-16 w-16 mx-auto object-cover border rounded shadow-sm">
                                        @else
                                            <span class="text-gray-400 italic text-[10px]">Tanpa Foto</span>
                                        @endif
                                    </td>
                                    <td class="border p-2 text-center whitespace-nowrap align-middle">
                                        <div class="flex justify-center gap-1">
                                            <a href="{{ route('reports.visual.edit', [$report->id, $visual->id]) }}" class="px-2 py-1 bg-yellow-600 text-white rounded text-[10px] font-bold hover:bg-yellow-700">Edit</a>
                                            <form action="{{ route('reports.visual.destroy', [$report->id, $visual->id]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-[10px] font-bold hover:bg-red-700" onclick="return confirm('Yakin hapus visual report ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-6 text-gray-500 italic">Belum ada data visual report atau hasil filter tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm">Kembali ke Daftar Laporan</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>