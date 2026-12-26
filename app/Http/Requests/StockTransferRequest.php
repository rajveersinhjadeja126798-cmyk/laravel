<?php

namespace App\Http\Requests;

use App\Models\StockTransfer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockTransferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product' => ['required', 'string', 'max:120'],
            'source_location' => ['required', 'string', Rule::in(StockTransfer::LOCATIONS)],
            'destination_location' => [
                'required',
                'string',
                Rule::in(StockTransfer::LOCATIONS),
                'different:source_location',
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'transfer_date' => ['required', 'date', 'date_format:Y-m-d'],
            'status' => ['required', 'string', Rule::in(StockTransfer::STATUSES)],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'destination_location.different' => 'Destination location must be different from the source location.',
            'quantity.integer' => 'Quantity must be a positive whole number greater than 0.',
            'quantity.min' => 'Quantity must be a positive whole number greater than 0.',
            'transfer_date.date_format' => 'Please enter a valid transfer date.',
        ];
    }
}
