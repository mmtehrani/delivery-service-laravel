<?php

namespace App\Http\Requests;

use App\Traits\Api;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateOrderStatusRequest extends FormRequest
{
    use Api;

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                'Registered',
                'PickedUp',
                'Sorted',
                'Dispatched',
                'Delivered'
            ])],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->apiResponse(422, $validator->errors()));
    }
}
