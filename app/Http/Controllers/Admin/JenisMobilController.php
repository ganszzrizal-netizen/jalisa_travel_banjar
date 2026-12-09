<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJenisMobilRequest;
use App\Http\Requests\Admin\UpdateJenisMobilRequest;
use App\Models\JenisMobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JenisMobilController extends Controller
{
    public function index(): View
    {
        $jenisMobils = JenisMobil::withCount('mobil')->latest()->paginate(10);

        return view('admin.jenis-mobil.index', compact('jenisMobils'));
    }

    public function create(): View
    {
        return view('admin.jenis-mobil.create');
    }

    public function store(StoreJenisMobilRequest $request): RedirectResponse
    {
        JenisMobil::create($request->validated());

        return redirect()->route('admin.jenis-mobil.index')->with('success', 'Jenis mobil berhasil ditambahkan.');
    }

    public function edit(JenisMobil $jenisMobil): View
    {
        return view('admin.jenis-mobil.edit', compact('jenisMobil'));
    }

    public function update(UpdateJenisMobilRequest $request, JenisMobil $jenisMobil): RedirectResponse
    {
        $jenisMobil->update($request->validated());

        return redirect()->route('admin.jenis-mobil.index')->with('success', 'Jenis mobil berhasil diperbarui.');
    }

    public function destroy(JenisMobil $jenisMobil): RedirectResponse
    {
        if ($jenisMobil->mobil()->exists()) {
            return back()->with('error', 'Jenis mobil masih dipakai oleh data mobil.');
        }

        $jenisMobil->delete();

        return redirect()->route('admin.jenis-mobil.index')->with('success', 'Jenis mobil berhasil dihapus.');
    }
}
