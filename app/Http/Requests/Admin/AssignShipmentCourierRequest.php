<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AssignShipmentCourierRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'courier_id' => ['required', 'integer', 'exists:couriers,id'],
        ];
    }

    /**
     * Get custom validation messages for courier assignment.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'courier_id.required' => 'Silakan pilih kurir yang akan ditugaskan.',
            'courier_id.integer' => 'Pilihan kurir tidak valid.',
            'courier_id.exists' => 'Data kurir yang dipilih tidak ditemukan.',
        ];
    }
}
