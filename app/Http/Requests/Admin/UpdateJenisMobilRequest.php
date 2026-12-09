<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJenisMobilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jenisMobil = $this->route('jenisMobil');
        $id = $jenisMobil instanceof \App\Models\JenisMobil ? $jenisMobil->id : $jenisMobil;

        return [
            'nama_jenis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenis_mobil', 'nama_jenis')->ignore($id),
            ],
        ];
    }
}
