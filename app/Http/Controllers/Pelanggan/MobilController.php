<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\JenisMobil;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MobilController extends Controller
{
    public function index(Request $request): View
    {
        $mobils = Mobil::with('jenisMobil')
            ->when($request->filled('merk'), fn ($query) => $query->where('merk', 'like', "%{$request->merk}%"))
            ->when($request->filled('jenis_mobil_id'), fn ($query) => $query->where('jenis_mobil_id', $request->jenis_mobil_id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $jenisMobils = JenisMobil::orderBy('nama_jenis')->get();
        $merks = Mobil::select('merk')->distinct()->orderBy('merk')->pluck('merk');

        return view('pelanggan.mobil.index', compact('mobils', 'jenisMobils', 'merks'));
    }

    public function show(Mobil $mobil): View
    {
        $mobil->load('jenisMobil');

        return view('pelanggan.mobil.show', compact('mobil'));
    }
}
