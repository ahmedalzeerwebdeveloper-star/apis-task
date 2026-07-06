<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $invoiceId = $this->route('invoice');

        return [
            'customer_id' => ['sometimes', 'required', 'integer', 'exists:customers,id'],
            'invoice_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('invoices', 'invoice_number')->ignore($invoiceId),
            ],
            'invoice_date' => ['sometimes', 'required', 'date'],
            'subtotal' => ['sometimes', 'required', 'numeric', 'min:0'],
            'tax' => ['sometimes', 'required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
