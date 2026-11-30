<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Perusahaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('companies.update', $company->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Nama Perusahaan</label>
                        <input type="text" name="nama_perusahaan" value="{{ $company->nama_perusahaan }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Group Perusahaan</label>
                        <input type="text" name="group_perusahaan" value="{{ $company->group_perusahaan }}" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $company->alamat }}</textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('companies.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>