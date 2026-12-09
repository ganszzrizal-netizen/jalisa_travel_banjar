<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMobilRequest;
use App\Http\Requests\Admin\UpdateMobilRequest;
use App\Models\JenisMobil;
use App\Models\Mobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MobilController extends Controller
{
    public function index(Request $request): View
    {
        $mobils = Mobil::with('jenisMobil')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('plat_nomor', 'like', "%{$search}%")
                        ->orWhere('merk', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('jenis_mobil_id'), fn ($query) => $query->where('jenis_mobil_id', $request->jenis_mobil_id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $jenisMobils = JenisMobil::orderBy('nama_jenis')->get();

        return view('admin.mobil.index', compact('mobils', 'jenisMobils'));
    }

    public function create(): View
    {
        $jenisMobils = JenisMobil::orderBy('nama_jenis')->get();

        return view('admin.mobil.create', compact('jenisMobils'));
    }

    public function store(StoreMobilRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        Mobil::create($data);

        return redirect()->route('admin.mobil.index')->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function edit(Mobil $mobil): View
    {
        $jenisMobils = JenisMobil::orderBy('nama_jenis')->get();

        return view('admin.mobil.edit', compact('mobil', 'jenisMobils'));
    }

    public function update(UpdateMobilRequest $request, Mobil $mobil): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($mobil->foto) {
                Storage::disk('public')->delete($mobil->foto);
            }

            $data['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        $mobil->update($data);

        return redirect()->route('admin.mobil.index')->with('success', 'Mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil): RedirectResponse
    {
        if ($mobil->penyewaan()->exists()) {
            return back()->with('error', 'Mobil sudah memiliki riwayat penyewaan sehingga tidak dapat dihapus.');
        }

        if ($mobil->foto) {
            Storage::disk('public')->delete($mobil->foto);
        }

        $mobil->delete();

        return redirect()->route('admin.mobil.index')->with('success', 'Mobil berhasil dihapus.');
    }
}
