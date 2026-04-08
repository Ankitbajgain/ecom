<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CreateCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_address_id' => ['nullable', 'integer', 'exists:customer_addresses,id'],
            'shipping_address.label' => ['required_without:customer_address_id', 'string', 'max:100'],
            'shipping_address.full_name' => ['required_without:customer_address_id', 'string', 'max:255'],
            'shipping_address.phone' => ['required_without:customer_address_id', 'string', 'max:30'],
            'shipping_address.line_1' => ['required_without:customer_address_id', 'string', 'max:255'],
            'shipping_address.line_2' => ['nullable', 'string', 'max:255'],
            'shipping_address.city' => ['required_without:customer_address_id', 'string', 'max:120'],
            'shipping_address.state' => ['required_without:customer_address_id', 'string', 'max:120'],
            'shipping_address.postal_code' => ['required_without:customer_address_id', 'string', 'max:40'],
            'shipping_address.country_code' => ['required_without:customer_address_id', 'string', 'size:2'],
            'save_address' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}