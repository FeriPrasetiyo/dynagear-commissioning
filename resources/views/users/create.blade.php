<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah User Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Password</label>
                        <input type="password" name="password" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Role / Tingkat Akses</label>
                        <select name="role" id="role" class="w-full border-gray-300 rounded-md shadow-sm" onchange="toggleCompanySelect()" required>
                            <option value="admin">Admin (Akses Penuh)</option>
                            <option value="user" selected>User (Hanya Lihat Perusahaan Tertentu)</option>
                        </select>
                    </div>

                    <!-- Pilihan Perusahaan (Hanya aktif jika role = user) -->
                    <div class="mb-4" id="company-field">
                        <label class="block font-medium text-sm text-gray-700">Pilih Perusahaan yang Diizinkan (View-Only)</label>
                        <select name="company_id" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}">{{ $company->nama_perusahaan }}</option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-gray-500">User ini hanya dapat melihat laporan dari perusahaan yang dipilih di sini.</span>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md font-bold">Simpan User</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        function toggleCompanySelect() {
            let role = document.getElementById('role').value;
            let companyField = document.getElementById('company-field');
            if (role === 'admin') {
                companyField.style.display = 'none';
            } else {
                companyField.style.display = 'block';
            }
        }
        // Jalankan saat load pertama
        toggleCompanySelect();
    </script>
</x-app-layout>