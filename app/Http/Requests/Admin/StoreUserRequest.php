<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,petugas,pelanggan'],
            'nik' => ['nullable', 'required_if:role,pelanggan', 'digits:16', 'unique:pelanggan,nik'],
            'no_sim' => ['nullable', 'required_if:role,pelanggan', 'string', 'max:50', 'unique:pelanggan,no_sim'],
            'alamat' => ['nullable', 'required_if:role,pelanggan', 'string'],
            'telepon' => ['nullable', 'required_if:role,pelanggan', 'string', 'max:20'],
        ];
    }
}
