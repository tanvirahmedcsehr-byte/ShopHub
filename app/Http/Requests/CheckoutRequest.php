<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $method = $this->input('payment_method');
        $needsReference = in_array($method, ['bank_transfer', 'bkash', 'nagad'], true);

        return [
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', Rule::in(['cod', 'bank_transfer', 'bkash', 'nagad'])],
            'payment_reference' => [$needsReference ? 'required' : 'nullable', 'string', 'max:255'],
        ];
    }
}
