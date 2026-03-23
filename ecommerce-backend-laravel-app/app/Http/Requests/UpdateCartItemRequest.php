<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => ['sometimes', 'integer', 'between:1,10'],
            'deliveryOptionId' => ['sometimes', 'string', 'exists:delivery_options,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (!$this->hasAny(['quantity', 'deliveryOptionId'])) {
                $validator->errors()->add('request', 'Provide quantity and/or deliveryOptionId.');
            }
        });
    }
}
