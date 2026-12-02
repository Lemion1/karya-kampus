<?php

namespace App\Http\Requests;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePublicationRequest extends FormRequest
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
            'body' => ['required', 'string', 'min:20'],
            'category' => ['required', Rule::enum(PublicationCategory::class)],
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'topics' => ['nullable', 'array'],
            'topics.*' => ['integer', 'exists:topics,id'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'document' => ['nullable', 'file', 'mimes:pdf,zip', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul publikasi wajib diisi.',
            'title.min' => 'Judul publikasi minimal :min karakter.',
            'body.required' => 'Isi materi publikasi wajib diisi.',
            'body.min' => 'Isi materi publikasi minimal :min karakter.',
            'category.required' => 'Kategori publikasi wajib dipilih.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'cover.image' => 'File sampul harus berupa gambar.',
            'cover.mimes' => 'Format gambar sampul hanya mendukung JPG, JPEG, atau PNG.',
            'cover.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'document.mimes' => 'Lampiran modul hanya mendukung format PDF atau ZIP.',
            'document.max' => 'Ukuran lampiran modul maksimal 5 MB.',
        ];
    }
}
