<?php

namespace App\Http\Requests\Admin;

use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:25', 'unique:couriers,phone'],
            'service_area' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in(Courier::STATUSES)],
        ];
    }

    /**
     * Get custom validation messages for courier creation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kurir wajib diisi.',
            'name.max' => 'Nama kurir maksimal 255 karakter.',
            'phone.required' => 'Nomor telepon kurir wajib diisi.',
            'phone.max' => 'Nomor telepon kurir maksimal 25 karakter.',
            'phone.unique' => 'Nomor telepon kurir ini sudah terdaftar.',
            'service_area.required' => 'Area layanan wajib diisi.',
            'service_area.max' => 'Area layanan maksimal 255 karakter.',
            'status.required' => 'Status kurir wajib dipilih.',
            'status.in' => 'Status kurir harus berupa Tersedia, Di jalan, atau Tidak aktif.',
        ];
    }
}
