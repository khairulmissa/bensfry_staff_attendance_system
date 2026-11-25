<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Kebenaran dah dikawal oleh middleware role:owner pada route
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'username' => strtolower(trim((string) $this->input('username'))),
            'staff_code' => strtoupper(trim((string) $this->input('staff_code'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($this->route('staff')),
            ],
            'staff_code' => [
                'required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/',
                Rule::unique('users', 'staff_code')->ignore($this->route('staff')),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'position' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'username' => 'username',
            'staff_code' => 'Staff ID',
            'phone' => 'no. telefon',
            'position' => 'jawatan',
            'password' => 'password',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Ruangan :attribute wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh mengandungi huruf, nombor, - dan _ (tiada ruang kosong).',
            'username.min' => 'Username mesti sekurang-kurangnya :min aksara.',
            'staff_code.unique' => 'Staff ID ini sudah digunakan.',
            'staff_code.regex' => 'Staff ID hanya boleh mengandungi huruf, nombor dan - (contoh: BF-014).',
            'phone.regex' => 'No. telefon hanya boleh mengandungi nombor, +, - dan ruang (contoh: 012-345 6789).',
            'password.confirmed' => 'Pengesahan password tidak sepadan.',
            'password.min' => 'Password mesti sekurang-kurangnya :min aksara.',
        ];
    }
}