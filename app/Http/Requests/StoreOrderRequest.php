<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPelanggan();
    }

    public function rules(): array
    {
        return [
            'cake_base_id'     => ['required', 'exists:cake_bases,id'],
            'cake_size_id'     => ['required', 'exists:cake_sizes,id'],
            'cake_height_id'   => ['required', 'exists:cake_heights,id'],
            'design_sample_id' => ['nullable', 'exists:design_samples,id'],
            'text_on_cake'     => ['nullable', 'string', 'max:150'],
            'candle_number'    => ['nullable', 'string', 'max:10'],
            'pickup_date'      => ['required', 'date'],
            'pickup_time'      => ['required'],
            'method'           => ['required', 'in:pickup,delivery'],
            'delivery_address' => ['required_if:method,delivery', 'nullable', 'string', 'max:500'],
            'customer_note'    => ['nullable', 'string', 'max:1000'],
            'idempotency_key'  => ['required', 'string'],
            'references'       => ['nullable', 'array', 'max:5'],
            'references.*'     => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // Max 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'cake_base_id.required'     => 'Silakan pilih kue dasar favoritmu.',
            'cake_size_id.required'     => 'Silakan pilih ukuran diameter kue.',
            'cake_height_id.required'   => 'Silakan pilih varian tinggi kue.',
            'pickup_date.required'      => 'Silakan pilih tanggal pengambilan kue.',
            'pickup_time.required'      => 'Silakan tentukan jam pengambilan kue.',
            'delivery_address.required_if' => 'Alamat pengiriman wajib diisi bila kamu memilih opsi diantar.',
            'references.*.max'          => 'Ukuran foto referensi maksimal 5 MB per berkas.',
            'references.*.mimes'        => 'Format foto referensi harus berupa JPG, PNG, atau WEBP.',
        ];
    }
}
