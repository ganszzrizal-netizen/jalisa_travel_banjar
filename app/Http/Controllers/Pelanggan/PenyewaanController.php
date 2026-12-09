<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggan\StorePenyewaanRequest;
use App\Models\Mobil;
use App\Models\Penyewaan;
use App\Services\PenyewaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenyewaanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $pelanggan = $request->user()->pelanggan;

        if (! $pelanggan) {
            return redirect()->route('pelanggan.profil.edit')
                ->with('error', 'Lengkapi profil pelanggan terlebih dahulu.');
        }

        $penyewaans = $pelanggan->penyewaan()
            ->with(['mobil.jenisMobil', 'pengembalian'])
            ->latest()
            ->paginate(10);

        return view('pelanggan.penyewaan.index', compact('penyewaans'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $pelanggan = $request->user()->pelanggan;

        if (! $pelanggan) {
            return redirect()->route('pelanggan.profil.edit')
                ->with('error', 'Lengkapi profil pelanggan terlebih dahulu.');
        }

        $mobils = Mobil::tersedia()->with('jenisMobil')->orderBy('merk')->get();
        $mobilTerpilih = $request->integer('mobil');

        return view('pelanggan.penyewaan.create', compact('mobils', 'mobilTerpilih'));
    }

    public function store(
        StorePenyewaanRequest $request,
        PenyewaanService $service
    ): RedirectResponse {
        $pelanggan = $request->user()->pelanggan;

        if (! $pelanggan) {
            return redirect()->route('pelanggan.profil.edit')
                ->with('error', 'Lengkapi profil pelanggan terlebih dahulu.');
        }

        $penyewaan = $service->buatPenyewaan($pelanggan, $request->validated());

        return redirect()->route('pelanggan.penyewaan.show', $penyewaan)
            ->with('success', 'Pengajuan penyewaan berhasil dikirim. Silakan tunggu persetujuan petugas.');
    }

    public function show(Request $request, Penyewaan $penyewaan): View|RedirectResponse
    {
        $pelanggan = $request->user()->pelanggan;

        if (! $pelanggan) {
            return redirect()->route('pelanggan.profil.edit')
                ->with('error', 'Lengkapi profil pelanggan terlebih dahulu.');
        }

        abort_if($penyewaan->pelanggan_id !== $pelanggan->id, 403);

        $penyewaan->load(['mobil.jenisMobil', 'petugas', 'pengembalian']);

        return view('pelanggan.penyewaan.show', compact('penyewaan'));
    }
}
