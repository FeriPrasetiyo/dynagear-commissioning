<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Baris Inspeksi - ') . $report->judul_laporan }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="deviceSearch()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('reports.item.update', [$report->id, $item->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- SECTION PENCARIAN MASTER DATA PERANGKAT (OPSIONAL SAAT EDIT) -->
                    <div class="mb-6 p-4 bg-gray-50 border rounded-lg relative">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ganti / Pilih Ulang dari Master Data Perangkat</label>
                        <p class="text-xs text-gray-500 mb-2">Ketik nama perangkat atau lokasi untuk memfilter pencarian (Opsional):</p>
                        
                        <!-- Input Pencarian -->
                        <input type="text" 
                               x-model="search" 
                               @focus="open = true" 
                               @click.away="open = false" 
                               placeholder="🔍 Ketik nama perangkat / lokasi station untuk mengubah data di bawah..." 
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
                        
                        <div x-show="open && filteredDevices.length === 0" class="absolute z-10 left-4 right-4 mt-1 bg-white border border-gray-300 rounded-md shadow-lg p-3 text-sm text-gray-500">
                            Perangkat tidak ditemukan.
                        </div>
                    </div>

                    <!-- FORM INPUT UTAMA (TERPISAH MENJADI DESKRIPSI, TYPE GEARBOX, & STATION) -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <input type="text" name="deskripsi" x-model="form.deskripsi" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required placeholder="Contoh: Gearbox Bonfiglioli">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type Gearbox</label>
                            <input type="text" name="type_gearbox" x-model="form.type_gearbox" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required placeholder="Contoh: 309 / C 32">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Station (Lokasi)</label>
                            <input type="text" name="station" x-model="form.station" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required placeholder="Contoh: Conveyor No. 1">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Serial Number</label>
                        <input type="text" name="serial_number" x-model="form.serial_number" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required placeholder="VN01210235502">
                    </div>

                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">GEAR TRANSMISSION INSPECTION RESULTS</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                        <div>
                            <label class="text-xs text-gray-500">Ratio [ i ]</label>
                            <input type="text" name="ratio" x-model="form.ratio" class="w-full border-gray-300 rounded-md text-sm" placeholder="77.2">
                        </div>
                        
                        <!-- Dropdown Align Output -->
                        <div>
                            <label class="text-xs text-gray-500">Align Output</label>
                            <select name="alignment_output" class="w-full border-gray-300 rounded-md text-sm bg-white">
                                <option value="Good" {{ $item->alignment_output == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Misalignment" {{ $item->alignment_output == 'Misalignment' ? 'selected' : '' }}>Misalignment</option>
                                <option value="Aligned" {{ $item->alignment_output == 'Aligned' ? 'selected' : '' }}>Aligned</option>
                                <option value="-" {{ $item->alignment_output == '-' ? 'selected' : '' }}>-</option>
                            </select>
                        </div>

                        <!-- Dropdown Align Input -->
                        <div>
                            <label class="text-xs text-gray-500">Align Input</label>
                            <select name="alignment_input" class="w-full border-gray-300 rounded-md text-sm bg-white">
                                <option value="Good" {{ $item->alignment_input == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Misalignment" {{ $item->alignment_input == 'Misalignment' ? 'selected' : '' }}>Misalignment</option>
                                <option value="Aligned" {{ $item->alignment_input == 'Aligned' ? 'selected' : '' }}>Aligned</option>
                                <option value="-" {{ $item->alignment_input == '-' ? 'selected' : '' }}>-</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-xs text-gray-500">Temp [°C]</label>
                            <input type="text" name="temp_c" value="{{ old('temp_c', $item->temp_c) }}" class="w-full border-gray-300 rounded-md text-sm" placeholder="45">
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-700 border-b pb-1 mb-2 mt-6">INDUCTION MOTOR INSPECTION RESULTS</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mb-4">
                        <div>
                            <label class="text-xs text-gray-500">Power [kW]</label>
                            <input type="text" name="power_kw" x-model="form.power_kw" class="w-full border-gray-300 rounded-md text-sm" placeholder="2.2">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Volt [RS]</label>
                            <input type="text" name="volt_rs" value="{{ old('volt_rs', $item->volt_rs) }}" class="w-full border-gray-300 rounded-md text-sm" placeholder="380">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Volt [ST]</label>
                            <input type="text" name="volt_st" value="{{ old('volt_st', $item->volt_st) }}" class="w-full border-gray-300 rounded-md text-sm" placeholder="380">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Volt [TR]</label>
                            <input type="text" name="volt_tr" value="{{ old('volt_tr', $item->volt_tr) }}" class="w-full border-gray-300 rounded-md text-sm" placeholder="380">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Current Load [A]</label>
                            <input type="text" name="current_load_a" value="{{ old('current_load_a', $item->current_load_a) }}" class="w-full border-gray-300 rounded-md text-sm" placeholder="4.5">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Remarks / Catatan Temuan</label>
                        <textarea name="remarks" class="w-full border-gray-300 rounded-md shadow-sm text-sm" rows="2" placeholder="Catatan kondisi operasional...">{{ old('remarks', $item->remarks) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('reports.item.index', $report->id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md font-bold text-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT ALPINE.JS UNTUK PENCARIAN & AUTOFILL MASTER DATA PADA EDIT -->
    <script>
        function deviceSearch() {
            return {
                search: '',
                open: false,
                devices: @json($devices),
                form: {
                    deskripsi: '{{ old('deskripsi', $item->deskripsi) }}',
                    type_gearbox: '{{ old('type_gearbox', $item->type_gearbox) }}',
                    station: '{{ old('station', $item->station) }}',
                    serial_number: '{{ old('serial_number', $item->serial_number) }}',
                    ratio: '{{ old('ratio', $item->ratio) }}',
                    power_kw: '{{ old('power_kw', $item->power_kw) }}'
                },
                get filteredDevices() {
                    if (this.search === '') {
                        return this.devices;
                    }
                    return this.devices.filter(device => {
                        return device.nama_perangkat.toLowerCase().includes(this.search.toLowerCase()) ||
                               device.lokasi.toLowerCase().includes(this.search.toLowerCase()) ||
                               device.kode_perangkat.toLowerCase().includes(this.search.toLowerCase());
                    });
                },
                selectDevice(device) {
                    // Mengisi secara otomatis ke masing-masing input terpisah berdasarkan pilihan perangkat baru
                    this.form.deskripsi = device.nama_perangkat;
                    this.form.type_gearbox = device.kategori || '';
                    this.form.station = device.lokasi || '';
                    this.form.serial_number = device.kode_perangkat;
                    this.form.ratio = device.ratio || '';
                    this.form.power_kw = device.power_kw || '';
                    
                    this.search = device.nama_perangkat + ' (' + device.lokasi + ')';
                    this.open = false;
                }
            }
        }
    </script>
</x-app-layout>