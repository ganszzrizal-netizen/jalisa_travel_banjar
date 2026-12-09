<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Services\PenyewaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenyewaanController extends Controller
{
    public function index(Request $request): View
    {
        $penyewaans = Penyewaan::with(['pelanggan.user', 'mobil', 'petugas', 'pengembalian'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->whereHas('pelanggan.user', fn ($user) => $user->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('mobil', fn ($mobil) => $mobil->where('plat_nomor', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.penyewaan.index', compact('penyewaans'));
    }

    public function show(Penyewaan $penyewaan): View
    {
        $penyewaan->load(['pelanggan.user', 'mobil.jenisMobil', 'petugas', 'pengembalian']);

        return view('petugas.penyewaan.show', compact('penyewaan'));
    }

    public function setujui(Request $request, Penyewaan $penyewaan, PenyewaanService $service): RedirectResponse
    {
        try {
            $service->setujui($penyewaan, $request->user()->id);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->with('error', $exception->validator->errors()->first());
        }

        return back()->with('success', 'Pengajuan penyewaan berhasil disetujui.');
    }

    public function tolak(Request $request, Penyewaan $penyewaan, PenyewaanService $service): RedirectResponse
    {
        try {
            $service->tolak($penyewaan, $request->user()->id);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->with('error', $exception->validator->errors()->first());
        }

        return back()->with('success', 'Pengajuan penyewaan berhasil ditolak.');
    }

    public function mulai(Penyewaan $penyewaan, PenyewaanService $service): RedirectResponse
    {
        try {
            $service->mulai($penyewaan);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->with('error', $exception->validator->errors()->first());
        }

        return back()->with('success', 'Penyewaan berhasil diubah menjadi berjalan.');
    }

    public function surat(Penyewaan $penyewaan): View
    {
        $penyewaan->load(['pelanggan.user', 'mobil.jenisMobil', 'petugas']);

        return view('petugas.penyewaan.surat', compact('penyewaan'));
    }
}
