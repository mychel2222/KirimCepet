<?php

namespace App\Http\Requests\Admin;

use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentStatusRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(Shipment::STATUSES)],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom validation messages for status updates.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pengiriman baru wajib dipilih.',
            'status.in' => 'Status pengiriman tidak valid.',
            'location.required' => 'Lokasi pembaruan status wajib diisi.',
            'location.max' => 'Lokasi maksimal 255 karakter.',
            'description.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
