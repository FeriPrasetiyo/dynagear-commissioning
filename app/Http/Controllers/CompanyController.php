<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::latest()->paginate(10);
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan'  => 'required|string|max:255',
            'group_perusahaan' => 'nullable|string|max:255',
            'alamat'           => 'required|string',
        ]);

        Company::create($request->all());

        return redirect()->route('companies.index')->with('success', 'Perusahaan berhasil ditambahkan!');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $request->validate([
            'nama_perusahaan'  => 'required|string|max:255',
            'group_perusahaan' => 'nullable|string|max:255',
            'alamat'           => 'required|string',
        ]);

        $company->update($request->all());

        return redirect()->route('companies.index')->with('success', 'Data perusahaan berhasil diperbarui!');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Perusahaan berhasil dihapus!');
    }
}