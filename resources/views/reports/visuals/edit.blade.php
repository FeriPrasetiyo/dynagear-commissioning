<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Visual Report - ') . $report->judul_laporan }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="deviceSearch()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-sm">
                        <strong class="font-bold">Terjadi kesalahan!</strong>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reports.visual.update', [$report->id, $visual->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- PENCARIAN MASTER DATA PERANGKAT (AUTOFILL) -->
                    <div class="mb-6 p-4 bg-gray-50 border rounded-lg relative">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pilih dari Master Data Perangkat (Opsional)</label>
                        <p class="text-xs text-gray-500 mb-2">Ketik nama perangkat atau lokasi untuk memperbarui spesifikasi di bawah:</p>

                        <input type="text"
                               x-model="search"
                               @focus="open = true"
                               @click.away="open = false"
                               placeholder="🔍 Cari perangkat / station..."
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">

                        <!-- Dropdown Hasil Pencarian -->
                        <div x-show="open && filteredDevices.length > 0"
                             class="absolute z-10 left-4 right-4 mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto">
                            <template x-for="device in filteredDevices" :key="device.id">
                                <div @click="selectDevice(device)"
                                     class="p-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 text-sm">
                                    <div class="font-bold text-gray-800" x-text="device.nama_perangkat"></div>
                                    <div class="text-xs text-gray-500">
                                        Type: <span x-text="device.kategori"></span> | Lokasi: <span x-text="device.lokasi"></span> | Serial: <span x-text="device.kode_perangkat"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- FORM UTAMA DATA UNIT -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Application</label>
                            <input type="text" name="application" x-model="form.application" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Accessories Used</label>
                            <input type="text" name="accessories" x-model="form.accessories" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">GEARBOX SPECIFICATION</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk Gearbox</label>
                            <input type="text" name="merk_gearbox" x-model="form.merk_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type Gearbox</label>
                            <input type="text" name="type_gearbox" x-model="form.type_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ratio [ i ]</label>
                            <input type="text" name="ratio" x-model="form.ratio" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Serial Number Gearbox</label>
                            <input type="text" name="serial_gearbox" x-model="form.serial_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">ELECTROMOTOR SPECIFICATION</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk Electromotor</label>
                            <input type="text" name="merk_motor" x-model="form.merk_motor" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type Electromotor</label>
                            <input type="text" name="type_motor" x-model="form.type_motor" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Power [kW]</label>
                            <input type="text" name="power_kw" x-model="form.power_kw" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Serial Number Electromotor</label>
                            <input type="text" name="serial_motor" x-model="form.serial_motor" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                    </div>

                    <!-- UPLOAD FOTO UNIT KESELURUHAN -->
                    <div class="mb-4 mt-6">
                        <label class="block text-sm font-medium text-gray-700">Foto Unit Keseluruhan</label>
                        @if($visual->unit_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $visual->unit_image) }}" class="h-28 object-cover border rounded">
                                <span class="text-xs text-gray-500">Foto saat ini</span>
                            </div>
                        @endif
                        <input type="file" name="unit_image" accept="image/*" class="w-full border border-gray-300 rounded-md p-2 text-sm bg-white">
                        <small class="text-gray-500">Biarkan kosong jika tidak ingin mengubah foto unit.</small>
                    </div>

                    <!-- KONDISI VISUAL & REKOMENDASI -->
                    <div class="flex items-center justify-between border-b pb-1 mb-3 mt-6">
                        <h4 class="font-bold text-gray-700">VISUAL CONDITION & RECOMMENDATION</h4>
                        <button type="button"
                                @click="addFinding()"
                                class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-bold transition">
                            + Tambah Temuan (> 1)
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <!-- Temuan 1 -->
                        <div class="p-4 bg-gray-50 border rounded-lg">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Judul Temuan 1</label>
                            <input type="text" name="finding_title_1" value="{{ old('finding_title_1', $visual->finding_title_1) }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm mb-2">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Temuan 1</label>
                            @if($visual->finding_image_1)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $visual->finding_image_1) }}" class="h-24 object-cover border rounded">
                                </div>
                            @endif
                            <input type="file" name="finding_image_1" accept="image/*" class="w-full border border-gray-300 rounded-md p-1 text-xs bg-white mb-2">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi 1</label>
                            <textarea name="recommendation_1" rows="2" class="w-full border-gray-300 rounded-md shadow-sm text-sm">{{ old('recommendation_1', $visual->recommendation_1) }}</textarea>
                        </div>

                        <!-- Temuan 2 -->
                        <div class="p-4 bg-gray-50 border rounded-lg">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Judul Temuan 2</label>
                            <input type="text" name="finding_title_2" value="{{ old('finding_title_2', $visual->finding_title_2) }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm mb-2">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Temuan 2</label>
                            @if($visual->finding_image_2)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $visual->finding_image_2) }}" class="h-24 object-cover border rounded">
                                </div>
                            @endif
                            <input type="file" name="finding_image_2" accept="image/*" class="w-full border border-gray-300 rounded-md p-1 text-xs bg-white mb-2">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi 2</label>
                            <textarea name="recommendation_2" rows="2" class="w-full border-gray-300 rounded-md shadow-sm text-sm">{{ old('recommendation_2', $visual->recommendation_2) }}</textarea>
                        </div>

                        <!-- Temuan Tambahan (> 2) -->
                        <template x-for="(item, index) in extraFindings" :key="item.uid">
                            <div class="p-4 bg-blue-50/40 border border-blue-200 rounded-lg">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-sm font-bold text-gray-800" x-text="'Judul Temuan ' + (index + 3)"></label>
                                    <button type="button"
                                            @click="removeFinding(index)"
                                            class="text-xs text-red-600 hover:text-red-800 font-semibold">
                                        Hapus
                                    </button>
                                </div>

                                <input type="text"
                                       :name="'extra_findings[' + index + '][title]'"
                                       x-model="item.title"
                                       class="w-full border-gray-300 rounded-md shadow-sm text-sm mb-2"
                                       placeholder="Judul temuan tambahan...">

                                <label class="block text-sm font-medium text-gray-700 mb-1" x-text="'Foto Temuan ' + (index + 3)"></label>
                                <template x-if="item.image">
                                    <div class="mb-2">
                                        <img :src="'/storage/' + item.image" class="h-24 object-cover border rounded">
                                        <span class="text-xs text-gray-500">Foto saat ini (biarkan kosong jika tidak diganti)</span>
                                    </div>
                                </template>
                                <input type="file"
                                       :name="'extra_findings[' + index + '][image]'"
                                       accept="image/*"
                                       class="w-full border border-gray-300 rounded-md p-1 text-xs bg-white mb-2">

                                <label class="block text-sm font-medium text-gray-700 mb-1" x-text="'Rekomendasi ' + (index + 3)"></label>
                                <textarea :name="'extra_findings[' + index + '][recommendation]'"
                                          x-model="item.recommendation"
                                          rows="2"
                                          class="w-full border-gray-300 rounded-md shadow-sm text-sm"
                                          placeholder="Saran perbaikan..."></textarea>
                            </div>
                        </template>
                    </div>

                    <!-- SIGNATURE / PENANDATANGAN -->
                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">SIGNATURE DETAILS</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dikerjakan Oleh (Nama)</label>
                            <input type="text" name="dikerjakan_oleh_nama" value="{{ old('dikerjakan_oleh_nama', $visual->dikerjakan_oleh_nama) }}" class="w-full border-gray-300 rounded-md text-sm mb-2">
                            <label class="block text-xs text-gray-500">Jabatan:</label>
                            <input type="text" name="dikerjakan_oleh_jabatan" value="{{ old('dikerjakan_oleh_jabatan', $visual->dikerjakan_oleh_jabatan) }}" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Disetujui Oleh (Nama)</label>
                            <input type="text" name="disetujui_oleh_nama" value="{{ old('disetujui_oleh_nama', $visual->disetujui_oleh_nama) }}" class="w-full border-gray-300 rounded-md text-sm mb-2">
                            <label class="block text-xs text-gray-500">Jabatan:</label>
                            <input type="text" name="disetujui_oleh_jabatan" value="{{ old('disetujui_oleh_jabatan', $visual->disetujui_oleh_jabatan) }}" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('reports.visual.index', $report->id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm font-bold">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md font-bold text-sm hover:bg-blue-700">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT ALPINE.JS UNTUK PENCARIAN & AUTOFILL MASTER DATA -->
    <script>
        function deviceSearch() {
            const rawExtra = @json(old('extra_findings', $visual->extra_findings ?? []));
            const initialExtra = Array.isArray(rawExtra)
                ? rawExtra.map((item, idx) => ({
                    uid: 'extra_' + idx + '_' + Math.random().toString(36).slice(2, 7),
                    title: item.title ?? '',
                    recommendation: item.recommendation ?? '',
                    image: item.image ?? null
                }))
                : [];

            return {
                search: '',
                open: false,
                devices: @json($devices ?? []),
                extraFindings: initialExtra,
                form: {
                    application: @json(old('application', $visual->application)),
                    accessories: @json(old('accessories', $visual->accessories)),
                    merk_gearbox: @json(old('merk_gearbox', $visual->merk_gearbox)),
                    type_gearbox: @json(old('type_gearbox', $visual->type_gearbox)),
                    ratio: @json(old('ratio', $visual->ratio)),
                    serial_gearbox: @json(old('serial_gearbox', $visual->serial_gearbox)),
                    merk_motor: @json(old('merk_motor', $visual->merk_motor)),
                    type_motor: @json(old('type_motor', $visual->type_motor)),
                    power_kw: @json(old('power_kw', $visual->power_kw)),
                    serial_motor: @json(old('serial_motor', $visual->serial_motor))
                },
                addFinding() {
                    this.extraFindings.push({
                        uid: 'extra_' + Date.now() + '_' + Math.random().toString(36).slice(2, 7),
                        title: '',
                        recommendation: '',
                        image: null
                    });
                },
                removeFinding(index) {
                    this.extraFindings.splice(index, 1);
                },
                get filteredDevices() {
                    if (this.search === '') {
                        return this.devices;
                    }
                    return this.devices.filter(device => {
                        return (device.nama_perangkat && device.nama_perangkat.toLowerCase().includes(this.search.toLowerCase())) ||
                               (device.lokasi && device.lokasi.toLowerCase().includes(this.search.toLowerCase())) ||
                               (device.kode_perangkat && device.kode_perangkat.toLowerCase().includes(this.search.toLowerCase()));
                    });
                },
                selectDevice(device) {
                    this.form.application = (device.nama_perangkat || '') + (device.lokasi ? ' (' + device.lokasi + ')' : '');
                    this.form.merk_gearbox = 'Bonfiglioli';
                    this.form.type_gearbox = device.kategori || '';
                    this.form.ratio = device.ratio || '';
                    this.form.serial_gearbox = device.kode_perangkat || '';
                    this.form.merk_motor = device.merk_motor || '';
                    this.form.type_motor = device.type_motor || '';
                    this.form.power_kw = device.power_kw || '';
                    this.form.serial_motor = device.serial_motor || '';

                    this.search = (device.nama_perangkat || '') + (device.lokasi ? ' - ' + device.lokasi : '');
                    this.open = false;
                }
            }
        }
    </script>
</x-app-layout>