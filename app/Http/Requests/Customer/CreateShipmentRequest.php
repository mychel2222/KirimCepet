<?php

namespace App\Http\Requests\Customer;

use App\Services\ShippingRateService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateShipmentRequest extends FormRequest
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
        $phoneRules = [
            'required',
            'string',
            'min:8',
            'max:20',
            'regex:/^(?=.*\d)[0-9+\-\s()]+$/',
        ];

        return [
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_phone' => $phoneRules,
            'sender_address' => ['required', 'string', 'max:1000'],
            'sender_city' => ['required', 'string', 'max:255'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => $phoneRules,
            'recipient_address' => ['required', 'string', 'max:1000'],
            'recipient_city' => ['required', 'string', 'max:255'],
            'actual_weight' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'length' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'width' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'height' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'service_type' => ['required', 'string', Rule::in(ShippingRateService::allowedServices())],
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
            'sender_name.max' => 'Nama pengirim maksimal 255 karakter.',
            'sender_phone.required' => 'Nomor telepon pengirim wajib diisi.',
            'sender_phone.min' => 'Nomor telepon pengirim minimal 8 karakter.',
            'sender_phone.max' => 'Nomor telepon pengirim maksimal 20 karakter.',
            'sender_phone.regex' => 'Format nomor telepon pengirim tidak valid.',
            'sender_address.required' => 'Alamat lengkap pengirim wajib diisi.',
            'sender_address.max' => 'Alamat pengirim maksimal 1000 karakter.',
            'sender_city.required' => 'Kota asal wajib diisi.',
            'sender_city.max' => 'Kota asal maksimal 255 karakter.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_name.max' => 'Nama penerima maksimal 255 karakter.',
            'recipient_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'recipient_phone.min' => 'Nomor telepon penerima minimal 8 karakter.',
            'recipient_phone.max' => 'Nomor telepon penerima maksimal 20 karakter.',
            'recipient_phone.regex' => 'Format nomor telepon penerima tidak valid.',
            'recipient_address.required' => 'Alamat lengkap penerima wajib diisi.',
            'recipient_address.max' => 'Alamat penerima maksimal 1000 karakter.',
            'recipient_city.required' => 'Kota tujuan wajib diisi.',
            'recipient_city.max' => 'Kota tujuan maksimal 255 karakter.',
            'actual_weight.required' => 'Berat aktual wajib diisi.',
            'actual_weight.numeric' => 'Berat aktual harus berupa angka.',
            'actual_weight.gt' => 'Berat aktual harus lebih dari 0 kg.',
            'length.required' => 'Panjang paket wajib diisi.',
            'length.numeric' => 'Panjang paket harus berupa angka.',
            'length.gt' => 'Panjang paket harus lebih dari 0 cm.',
            'width.required' => 'Lebar paket wajib diisi.',
            'width.numeric' => 'Lebar paket harus berupa angka.',
            'width.gt' => 'Lebar paket harus lebih dari 0 cm.',
            'height.required' => 'Tinggi paket wajib diisi.',
            'height.numeric' => 'Tinggi paket harus berupa angka.',
            'height.gt' => 'Tinggi paket harus lebih dari 0 cm.',
            'service_type.required' => 'Pilihan layanan wajib dipilih.',
            'service_type.in' => 'Pilihan layanan harus Reguler, Express, atau Same Day.',
        ];
    }
}
