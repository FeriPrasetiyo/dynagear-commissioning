<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Visual Report - ') . $report->judul_laporan }}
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

                <form action="{{ route('reports.visual.store', $report->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- PENCARIAN MASTER DATA PERANGKAT (AUTOFILL) -->
                    <div class="mb-6 p-4 bg-gray-50 border rounded-lg relative">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pilih dari Master Data Perangkat (Opsional)</label>
                        <p class="text-xs text-gray-500 mb-2">Ketik nama perangkat atau lokasi untuk mengisi otomatis spesifikasi di bawah:</p>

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
                            <input type="text" name="application" x-model="form.application" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required placeholder="Contoh: Conveyor Line 1">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Accessories Used</label>
                            <input type="text" name="accessories" x-model="form.accessories" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Contoh: Torque Arm, Coupling">
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">GEARBOX SPECIFICATION</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk Gearbox</label>
                            <input type="text" name="merk_gearbox" x-model="form.merk_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Bonfiglioli">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type Gearbox</label>
                            <input type="text" name="type_gearbox" x-model="form.type_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="C 32 2 PHS">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ratio [ i ]</label>
                            <input type="text" name="ratio" x-model="form.ratio" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="77.2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Serial Number Gearbox</label>
                            <input type="text" name="serial_gearbox" x-model="form.serial_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="VN012102">
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">ELECTROMOTOR SPECIFICATION</h4>

                    <!-- PENCARIAN MASTER DATA ELECTROMOTOR (AUTOFILL) -->
                    <div class="mb-4 p-4 bg-gray-50 border rounded-lg relative">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pilih dari Master Data Electromotor (Opsional)</label>
                        <p class="text-xs text-gray-500 mb-2">Ketik merk, type, power, atau serial number untuk mengisi otomatis spesifikasi electromotor di bawah:</p>

                        <input type="text"
                               x-model="motorSearch"
                               @focus="openMotor = true"
                               @click.away="openMotor = false"
                               placeholder="🔍 Cari merk / type / power / serial electromotor..."
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">

                        <!-- Dropdown Hasil Pencarian Electromotor -->
                        <div x-show="openMotor && filteredMotors.length > 0"
                             class="absolute z-10 left-4 right-4 mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto">
                            <template x-for="motor in filteredMotors" :key="motor.id">
                                <div @click="selectMotor(motor)"
                                     class="p-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 text-sm">
                                    <div class="font-bold text-gray-800" x-text="motor.merk_motor"></div>
                                    <div class="text-xs text-gray-500">
                                        Type: <span x-text="motor.type_motor || '-'"></span> | Power: <span x-text="motor.power_kw ? motor.power_kw + ' kW' : '-'"></span> | Serial: <span x-text="motor.serial_motor || '-'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk Electromotor</label>
                            <input type="text" name="merk_motor" x-model="form.merk_motor" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Bonfiglioli / Motive">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type Electromotor</label>
                            <input type="text" name="type_motor" x-model="form.type_motor" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="BN 100L 4">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Power [kW]</label>
                            <input type="text" name="power_kw" x-model="form.power_kw" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="2.2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Serial Number Electromotor</label>
                            <input type="text" name="serial_motor" x-model="form.serial_motor" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="MOT98213">
                        </div>
                    </div>

                    <!-- UPLOAD FOTO UNIT KESELURUHAN -->
                    <div class="mb-4 mt-6">
                        <label class="block text-sm font-medium text-gray-700">Foto Unit Keseluruhan</label>
                        <input type="file" name="unit_image" accept="image/*" class="w-full border border-gray-300 rounded-md p-2 text-sm bg-white">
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
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-sm font-bold text-gray-700">Judul Temuan 1</label>
                                <span class="text-[11px] text-gray-400">Temuan 1</span>
                            </div>
                            <input type="text" name="finding_title_1" value="{{ old('finding_title_1') }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm mb-2" placeholder="Contoh: Oil Leakage on Output Seal">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Temuan 1</label>
                            <input type="file" name="finding_image_1" accept="image/*" class="w-full border border-gray-300 rounded-md p-1 text-xs bg-white mb-2">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi 1</label>
                            <textarea name="recommendation_1" rows="2" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Saran perbaikan...">{{ old('recommendation_1') }}</textarea>
                        </div>

                        <!-- Temuan 2 -->
                        <div class="p-4 bg-gray-50 border rounded-lg" x-show="showFinding2 || extraFindings.length > 0">
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-sm font-bold text-gray-700">Judul Temuan 2</label>
                                <button type="button"
                                        x-show="extraFindings.length === 0"
                                        @click="showFinding2 = false"
                                        class="text-xs text-red-600 hover:text-red-800 font-semibold">
                                    Hapus
                                </button>
                            </div>
                            <input type="text" name="finding_title_2" value="{{ old('finding_title_2') }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm mb-2" placeholder="Contoh: Abnormal Vibration">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Temuan 2</label>
                            <input type="file" name="finding_image_2" accept="image/*" class="w-full border border-gray-300 rounded-md p-1 text-xs bg-white mb-2">

                            <label class="block text-sm font-medium text-gray-700 mb-1">Rekomendasi 2</label>
                            <textarea name="recommendation_2" rows="2" class="w-full border-gray-300 rounded-md shadow-sm text-sm" placeholder="Saran perbaikan...">{{ old('recommendation_2') }}</textarea>
                        </div>

                        <!-- Temuan Tambahan Dinamis (> 2) -->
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
                            <input type="text" name="dikerjakan_oleh_nama" value="{{ old('dikerjakan_oleh_nama') }}" class="w-full border-gray-300 rounded-md text-sm mb-2" placeholder="Nama Teknisi">
                            <label class="block text-xs text-gray-500">Jabatan:</label>
                            <input type="text" name="dikerjakan_oleh_jabatan" value="{{ old('dikerjakan_oleh_jabatan', 'Field Service') }}" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Disetujui Oleh (Nama)</label>
                            <input type="text" name="disetujui_oleh_nama" value="{{ old('disetujui_oleh_nama') }}" class="w-full border-gray-300 rounded-md text-sm mb-2" placeholder="Nama Supervisor / Klien">
                            <label class="block text-xs text-gray-500">Jabatan:</label>
                            <input type="text" name="disetujui_oleh_jabatan" value="{{ old('disetujui_oleh_jabatan', 'Client Representative') }}" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('reports.visual.index', $report->id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm font-bold">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md font-bold text-sm hover:bg-blue-700">Simpan Visual Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT ALPINE.JS UNTUK PENCARIAN & AUTOFILL MASTER DATA -->
    <script>
        function deviceSearch() {
            return {
                search: '',
                open: false,
                devices: @json($devices ?? []),
                motorSearch: '',
                openMotor: false,
                electromotors: @json($electromotors ?? []),
                showFinding2: false,
                extraFindings: [],
                form: {
                    application: '',
                    accessories: '',
                    merk_gearbox: '',
                    type_gearbox: '',
                    ratio: '',
                    serial_gearbox: '',
                    merk_motor: '',
                    type_motor: '',
                    power_kw: '',
                    serial_motor: ''
                },
                addFinding() {
                    if (!this.showFinding2) {
                        this.showFinding2 = true;
                        return;
                    }
                    this.extraFindings.push({
                        uid: Date.now() + Math.random(),
                        title: '',
                        recommendation: ''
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
                get filteredMotors() {
                    if (this.motorSearch === '') {
                        return this.electromotors;
                    }
                    return this.electromotors.filter(motor => {
                        return (motor.merk_motor && motor.merk_motor.toLowerCase().includes(this.motorSearch.toLowerCase())) ||
                               (motor.type_motor && motor.type_motor.toLowerCase().includes(this.motorSearch.toLowerCase())) ||
                               (motor.power_kw && String(motor.power_kw).toLowerCase().includes(this.motorSearch.toLowerCase())) ||
                               (motor.serial_motor && motor.serial_motor.toLowerCase().includes(this.motorSearch.toLowerCase()));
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
                },
                selectMotor(motor) {
                    this.form.merk_motor = motor.merk_motor || '';
                    this.form.type_motor = motor.type_motor || '';
                    this.form.power_kw = motor.power_kw || '';
                    this.form.serial_motor = motor.serial_motor || '';

                    this.motorSearch = (motor.merk_motor || '') + (motor.type_motor ? ' - ' + motor.type_motor : '');
                    this.openMotor = false;
                }
            }
        }
    </script>
</x-app-layout>