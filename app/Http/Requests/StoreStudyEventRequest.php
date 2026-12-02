<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudyEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:200'],
            'description' => ['required', 'string', 'min:15'],
            'location' => ['required', 'string', 'max:200'],
            'event_date' => ['required', 'date'],
            'registration_url' => ['nullable', 'url', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul agenda wajib diisi.',
            'title.min' => 'Judul agenda minimal :min karakter.',
            'description.required' => 'Deskripsi agenda wajib diisi.',
            'description.min' => 'Deskripsi agenda minimal :min karakter.',
            'location.required' => 'Lokasi pelaksanaan wajib diisi.',
            'event_date.required' => 'Tanggal dan waktu agenda wajib diisi.',
            'event_date.date' => 'Format tanggal agenda tidak valid.',
            'registration_url.url' => 'Tautan pendaftaran harus berupa URL yang valid.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.mimes' => 'Format poster hanya mendukung JPG, JPEG, atau PNG.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}
