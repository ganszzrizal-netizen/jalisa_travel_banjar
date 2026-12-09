<?php

namespace App\Http\Requests\Pelanggan;

use Illuminate\Foundation\Http\FormRequest;

class StorePenyewaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobil_id' => ['required', 'exists:mobil,id'],
            'tanggal_sewa' => ['required', 'date', 'after_or_equal:today'],
            'lama_sewa' => ['required', 'integer', 'min:1', 'max:365'],
            'deposit' => ['required', 'numeric', 'min:0'],
        ];
    }
}
