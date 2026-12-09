<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\StorePengembalianRequest;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use App\Services\PenyewaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    public function index(): View
    {
        $pengembalians = Pengembalian::with(['penyewaan.pelanggan.user', 'penyewaan.mobil'])
            ->latest()
            ->paginate(10);

        return view('petugas.pengembalian.index', compact('pengembalians'));
    }

    public function create(Penyewaan $penyewaan): View|RedirectResponse
    {
        if (! in_array($penyewaan->status, ['disetujui', 'berjalan'], true)) {
            return redirect()->route('petugas.penyewaan.show', $penyewaan)
                ->with('error', 'Penyewaan ini tidak dapat diproses pengembaliannya.');
        }

        $penyewaan->load(['pelanggan.user', 'mobil.jenisMobil', 'pengembalian']);

        return view('petugas.pengembalian.create', compact('penyewaan'));
    }

    public function store(
        StorePengembalianRequest $request,
        Penyewaan $penyewaan,
        PenyewaanService $service
    ): RedirectResponse {
        try {
            $pengembalian = $service->prosesPengembalian(
                $penyewaan,
                $request->validated('tanggal_kembali_aktual')
            );
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->with('error', $exception->validator->errors()->first());
        }

        return redirect()->route('petugas.penyewaan.show', $penyewaan)
            ->with('success', "Pengembalian berhasil diproses. Denda: Rp {$pengembalian->denda}");
    }
}
