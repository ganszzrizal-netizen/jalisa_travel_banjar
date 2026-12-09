<?php

namespace App\Http\Requests\Pelanggan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();
        $pelangganId = $user->pelanggan?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('pelanggan', 'nik')->ignore($pelangganId),
            ],
            'no_sim' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pelanggan', 'no_sim')->ignore($pelangganId),
            ],
            'alamat' => ['required', 'string'],
            'telepon' => ['required', 'string', 'max:20'],
        ];
    }
}
