<?php

namespace App\Http\Requests;

use App\Helpers\LogActivity;
use App\Traits\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class ApiFormRequest extends FormRequest
{
    use ApiResponse;

    protected $subject = 'Error validation';

    protected $endpoint = '';

    public function authorize(): bool
    {
        return true;
    }

    public function failedValidation(Validator $validator)
    {

        LogActivity::addToLog($this->subject,'false',$this->endpoint,'',json_encode($validator->errors(),true));

        throw new HttpResponseException($this->errorResponse('The given data was invalid', $validator->errors(), 422));
    }
}
