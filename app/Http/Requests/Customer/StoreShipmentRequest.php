<?php

namespace App\Http\Requests\Customer;

use App\Http\Controllers\Customer\DashboardController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShipmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isCustomer();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_phone' => ['required', 'string', 'max:20'],
            'sender_address' => ['required', 'string', 'max:1000'],
            'sender_city' => ['nullable', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'recipient_city' => ['required', 'string', Rule::in(array_keys(DashboardController::EAST_JAVA_TARIFFS))],
            'recipient_address' => ['required', 'string', 'max:1000'],
            'actual_weight' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'length' => ['required', 'numeric', 'min:1', 'max:500'],
            'width' => ['required', 'numeric', 'min:1', 'max:500'],
            'height' => ['required', 'numeric', 'min:1', 'max:500'],
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sender_name.required' => 'Nama pengirim wajib diisi.',
            'sender_phone.required' => 'Nomor telepon pengirim wajib diisi.',
            'sender_address.required' => 'Alamat penjemputan wajib diisi.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'recipient_city.required' => 'Kota tujuan wajib dipilih.',
            'recipient_city.in' => 'Kota tujuan harus termasuk area layanan Jawa Timur.',
            'recipient_address.required' => 'Alamat lengkap penerima wajib diisi.',
            'actual_weight.required' => 'Berat aktual paket wajib diisi.',
            'actual_weight.min' => 'Berat aktual minimal 0,1 kg.',
            'length.required' => 'Panjang paket wajib diisi.',
            'width.required' => 'Lebar paket wajib diisi.',
            'height.required' => 'Tinggi paket wajib diisi.',
        ];
    }
}
