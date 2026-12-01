<?php

namespace Modules\Pendaftaran\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PilihanProdiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pilihan = $this->route('pilihan');

        return ! $pilihan || $pilihan->user_id === $this->user()?->id;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'nama_prodi' => [...$presence, 'string', 'max:150'],
            'jenjang' => [...$presence, Rule::in(['D3', 'D4', 'S1', 'S2', 'S3'])],
        ];
    }
}
