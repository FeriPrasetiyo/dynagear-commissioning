<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $devices = Device::when($search, function ($query, $search) {
                return $query->where('kode_perangkat', 'like', "%{$search}%")
                            ->orWhere('nama_perusahaan', 'like', "%{$search}%") // Jika ada kolom deskripsi/nama perangkat
                            ->orWhere('kategori', 'like', "%{$search}%")       // Atau kolom type gearbox
                            ->orWhere('lokasi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('devices.index', compact('devices', 'search'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_perangkat' => 'required|string|unique:devices',
            'nama_perangkat' => 'required|string|max:255',
            'kategori'       => 'required|string',
            'lokasi'         => 'required|string',
            'status'         => 'required|in:baik,rusak,maintenance',
        ]);

        Device::create($request->all());

        return redirect()->route('devices.index')->with('success', 'Perangkat berhasil ditambahkan!');
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $request->validate([
            'kode_perangkat' => 'required|string|unique:devices,kode_perangkat,' . $device->id,
            'nama_perangkat' => 'required|string|max:255',
            'kategori'       => 'required|string',
            'lokasi'         => 'required|string',
            'status'         => 'required|in:baik,rusak,maintenance',
        ]);

        $device->update($request->all());

        return redirect()->route('devices.index')->with('success', 'Data perangkat berhasil diperbarui!');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('devices.index')->with('success', 'Perangkat berhasil dihapus!');
    }
}