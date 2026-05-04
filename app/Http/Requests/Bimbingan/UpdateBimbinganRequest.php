<?php

namespace App\Http\Requests\Bimbingan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBimbinganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_bimbingan' => ['required', 'date', 'before_or_equal:today'],
            'rangkuman' => ['required', 'string', 'min:10'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_bimbingan.required' => 'Tanggal bimbingan wajib diisi.',
            'tanggal_bimbingan.date' => 'Format tanggal tidak valid.',
            'tanggal_bimbingan.before_or_equal' => 'Tanggal bimbingan tidak boleh lebih dari hari ini.',
            'rangkuman.required' => 'Rangkuman hasil bimbingan wajib diisi.',
            'rangkuman.min' => 'Rangkuman minimal terdiri dari 10 karakter.',
        ];
    }
}