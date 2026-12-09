<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggan\UpdateProfilRequest;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('pelanggan.profil.edit', [
            'user' => $user,
            'pelanggan' => $user->pelanggan,
        ]);
    }

    public function update(UpdateProfilRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data) {
            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            Pelanggan::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => $data['nik'],
                    'no_sim' => $data['no_sim'],
                    'alamat' => $data['alamat'],
                    'telepon' => $data['telepon'],
                ]
            );
        });

        return redirect()->route('pelanggan.profil.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
