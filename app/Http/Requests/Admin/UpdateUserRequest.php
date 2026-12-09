<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $userId = $user instanceof \App\Models\User ? $user->id : $user;
        $pelangganId = $user instanceof \App\Models\User ? $user->pelanggan?->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,petugas,pelanggan'],
            'nik' => [
                'nullable',
                'required_if:role,pelanggan',
                'digits:16',
                Rule::unique('pelanggan', 'nik')->ignore($pelangganId),
            ],
            'no_sim' => [
                'nullable',
                'required_if:role,pelanggan',
                'string',
                'max:50',
                Rule::unique('pelanggan', 'no_sim')->ignore($pelangganId),
            ],
            'alamat' => ['nullable', 'required_if:role,pelanggan', 'string'],
            'telepon' => ['nullable', 'required_if:role,pelanggan', 'string', 'max:20'],
        ];
    }
}
