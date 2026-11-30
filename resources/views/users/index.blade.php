<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Pengguna (User Management)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-bold text-sm">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 text-red-600 font-bold text-sm">{{ session('error') }}</div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm font-bold hover:bg-gray-600">
                        ← Kembali ke Dashboard
                    </a>
                    <a href="{{ route('users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-bold hover:bg-blue-700">
                        + Tambah User Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200 text-sm">
                        <thead>
                            <tr class="bg-gray-100 uppercase text-xs">
                                <th class="border p-2 text-center w-10">No</th>
                                <th class="border p-2 text-left">Nama</th>
                                <th class="border p-2 text-left">Email</th>
                                <th class="border p-2 text-center">Role / Hak Akses</th>
                                <th class="border p-2 text-left">Perusahaan Yang Dilihat (View-Only)</th>
                                <th class="border p-2 text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $u)
                                <tr>
                                    <td class="border p-2 text-center font-bold">{{ $loop->iteration }}</td>
                                    <td class="border p-2 font-semibold">{{ $u->name }}</td>
                                    <td class="border p-2 text-gray-600">{{ $u->email }}</td>
                                    <td class="border p-2 text-center">
                                        @if($u->role === 'admin')
                                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded font-bold text-xs">ADMIN</span>
                                        @else
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded font-bold text-xs">USER (VIEW-ONLY)</span>
                                        @endif
                                    </td>
                                    <td class="border p-2">
                                        @if($u->role === 'admin')
                                            <span class="text-gray-400 italic text-xs">Akses Penuh (Semua Perusahaan)</span>
                                        @else
                                            <span class="font-semibold text-emerald-700">{{ $u->company->nama_perusahaan ?? 'Belum dipilih' }}</span>
                                        @endif
                                    </td>
                                    <td class="border p-2 text-center">
                                        <div class="flex justify-center gap-1">
                                            <a href="{{ route('users.edit', $u->id) }}" class="px-2 py-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700">Edit</a>
                                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs font-bold hover:bg-red-700" onclick="return confirm('Hapus user ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-gray-500 italic">Belum ada data user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>