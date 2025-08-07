<?php

namespace App\Http\Requests;

use App\Traits\Api;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateOrderRequest extends FormRequest
{
    use Api;

    public function rules(): array
    {
        return [
            'sender_name' => 'required|string|min:3',
            'sender_mobile' => 'required|digits:11',
            'sender_address' => 'required|string|min:10',
            'sender_postal_code' => 'nullable|string',
            'receiver_name' => 'required|string|min:3',
            'receiver_mobile' => 'required|digits:11',
            'receiver_address' => 'required|string|min:10',
            'receiver_postal_code' => 'nullable|string',
            'parcel_weight' => 'required|numeric|min:0',
            'barcode' => ['required', 'digits:10', 'unique:orders,barcode', function ($attribute, $value, $fail) {
                if (!self::isValidBarcode($value)) {
                    $fail('The barcode is not valid, check PDF file :)');
                }
            }],
        ];
    }

    public static function isValidBarcode($barcode): bool
    {
        if (!preg_match('/^\d{10}$/', $barcode)) {
            return false;
        }
        $code = substr($barcode, 0, 9);
        $checkDigit = substr($barcode, 9, 1);
        $sum = array_sum(str_split($code));
        //  echo ($sum % 10) == $checkDigit;die;
        return ($sum % 10) == $checkDigit;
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
