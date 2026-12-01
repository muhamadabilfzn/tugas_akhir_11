<?php

namespace Modules\Pendaftaran\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pengajuan = $this->route('pengajuan');

        return ! $pengajuan || $pengajuan->pilihanProdi?->user_id === $this->user()?->id;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'pilihan_prodi_id' => [...$presence, 'integer', Rule::exists('pilihan_prodi', 'id')->where('user_id', $this->user()?->id)],
            'nama' => [...$presence, 'string', 'max:255'],
            'asal_sekolah' => [...$presence, 'string', 'max:255'],
            'email' => [...$presence, 'email', 'max:255'],
            'no_hp' => [...$presence, 'string', 'regex:/^\+?[0-9]{8,19}$/'],
            'berkas' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'extensions:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'no_hp.regex' => 'Nomor HP harus berisi 8-19 digit. Awalan + diperbolehkan.',
            'pilihan_prodi_id.exists' => 'Pilihan prodi tidak tersedia untuk akun ini.',
            'berkas.mimes' => 'Berkas harus berformat JPG, JPEG, PNG, atau PDF.',
            'berkas.extensions' => 'Berkas harus berformat JPG, JPEG, PNG, atau PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 2 MB.',
        ];
    }
}
