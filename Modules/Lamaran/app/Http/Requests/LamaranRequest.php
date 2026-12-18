<?php

namespace Modules\Lamaran\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lowongan_id' => ['required', 'exists:lowongans,id'],
            'deskripsi_lamaran' => ['required', 'string', 'min:10'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'lowongan_id.required' => 'Silakan pilih lowongan pekerjaan.',
            'lowongan_id.exists' => 'Lowongan yang dipilih tidak valid.',
            'deskripsi_lamaran.required' => 'Deskripsi singkat lamaran wajib diisi.',
            'deskripsi_lamaran.min' => 'Deskripsi lamaran minimal 10 karakter.',
            'cv_file.mimes' => 'Format CV harus berupa PDF, DOC, atau DOCX.',
            'cv_file.max' => 'Ukuran file CV maksimal 2 MB.',
        ];
    }
}