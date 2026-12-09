<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMobilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mobil = $this->route('mobil');
        $id = $mobil instanceof \App\Models\Mobil ? $mobil->id : $mobil;

        return [
            'jenis_mobil_id' => ['required', 'exists:jenis_mobil,id'],
            'plat_nomor' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mobil', 'plat_nomor')->ignore($id),
            ],
            'merk' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1990', 'max:' . (now()->year + 1)],
            'tarif_per_hari' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:tersedia,disewa'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
