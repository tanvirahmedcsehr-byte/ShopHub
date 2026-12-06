<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            return [
                'quantity' => ['required', 'integer', 'min:0', 'max:99'],
            ];
        }

        return [
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ];
    }
}
