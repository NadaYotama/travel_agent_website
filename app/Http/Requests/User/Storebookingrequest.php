<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'promo_code' => filled($this->input('promo_code'))
                ? Str::upper(trim($this->input('promo_code')))
                : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'participants' => ['required', 'array', 'min:1', 'max:20'],
            'participants.*.name' => ['required', 'string', 'max:255'],
            'participants.*.id_number' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'participants.*.phone' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'promo_code' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'participants' => 'peserta',
            'participants.*.name' => 'nama peserta',
            'participants.*.id_number' => 'nomor identitas',
            'participants.*.phone' => 'nomor telepon peserta',
            'promo_code' => 'kode promo',
            'notes' => 'catatan',
        ];
    }

    public function messages(): array
    {
        return [
            'participants.required' => 'Tambahkan minimal satu peserta.',
            'participants.min' => 'Tambahkan minimal satu peserta.',
            'participants.*.name.required' => 'Nama lengkap setiap peserta wajib diisi.',
            'participants.*.id_number.required' => 'Nomor identitas setiap peserta wajib diisi.',
            'participants.*.phone.required' => 'Nomor telepon setiap peserta wajib diisi.',
            'participants.*.id_number.regex' => 'Nomor identitas peserta hanya boleh berisi angka.',
            'participants.*.phone.regex' => 'Nomor telepon peserta hanya boleh berisi angka.',
        ];
    }
}
