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
            'participants.*.id_number' => ['nullable', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'participants.*.phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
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
            'participants.*.id_number.regex' => 'Nomor identitas peserta hanya boleh berisi angka.',
            'participants.*.phone.regex' => 'Nomor telepon peserta hanya boleh berisi angka.',
        ];
    }
}
