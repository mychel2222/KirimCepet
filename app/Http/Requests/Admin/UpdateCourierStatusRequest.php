<?php

namespace App\Http\Requests\Admin;

use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierStatusRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(Courier::STATUSES)],
        ];
    }

    /**
     * Get custom validation messages for courier status updates.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status kurir wajib dipilih.',
            'status.in' => 'Status kurir harus berupa Tersedia, Di jalan, atau Tidak aktif.',
        ];
    }
}
