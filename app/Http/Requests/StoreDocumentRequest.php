<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxKb = config('cognitia.max_upload_size_kb');

        return [
            'file' => [
                'required',
                File::types(['pdf'])->max($maxKb),
            ],
            'title' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Rules for Livewire uploads (no "file" rule — property is already an UploadedFile).
     *
     * @return array<string, mixed>
     */
    public static function livewireRules(): array
    {
        $maxKb = config('cognitia.max_upload_size_kb');

        return [
            'file' => ['required', 'mimes:pdf', 'max:'.$maxKb],
            'title' => ['nullable', 'string', 'max:255'],
        ];
    }
}
