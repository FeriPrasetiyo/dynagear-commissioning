<?php

namespace App\Http\Controllers;

use App\Models\Electromotor;
use Illuminate\Http\Request;

class ElectromotorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $electromotors = Electromotor::when($search, function ($query, $search) {
                $query->where('merk_motor', 'like', "%{$search}%")
                      ->orWhere('type_motor', 'like', "%{$search}%")
                      ->orWhere('power_kw', 'like', "%{$search}%")
                      ->orWhere('serial_motor', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('electromotors.index', compact('electromotors', 'search'));
    }

    public function create()
    {
        return view('electromotors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merk_motor'   => 'required|string|max:255',
            'type_motor'   => 'nullable|string|max:255',
            'power_kw'     => 'nullable|string|max:100',
            'serial_motor' => 'nullable|string|max:255',
        ]);

        Electromotor::create($validated);

        return redirect()->route('electromotors.index')
                         ->with('success', 'Data Electromotor berhasil ditambahkan.');
    }

    public function edit(Electromotor $electromotor)
    {
        $electromotors = Electromotor::orderBy('merk_motor')->get();

        return view('electromotors.edit', compact('electromotor', 'electromotors'));
    }

    public function update(Request $request, Electromotor $electromotor)
    {
        $validated = $request->validate([
            'merk_motor'   => 'required|string|max:255',
            'type_motor'   => 'nullable|string|max:255',
            'power_kw'     => 'nullable|string|max:100',
            'serial_motor' => 'nullable|string|max:255',
        ]);

        $electromotor->update($validated);

        return redirect()->route('electromotors.index')
                         ->with('success', 'Data Electromotor berhasil diperbarui.');
    }

    public function destroy(Electromotor $electromotor)
    {
        $electromotor->delete();

        return redirect()->route('electromotors.index')
                         ->with('success', 'Data Electromotor berhasil dihapus.');
    }
}