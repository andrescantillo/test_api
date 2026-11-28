<?php

namespace App\Http\Requests;

class LoginRequest extends ApiFormRequest
{
    protected $subject = 'Error login';

    protected $endpoint = 'LoginApi';

    public function rules()
    {
        return [
            'nick' => 'required|string',
            'password' => 'required|string'
        ];
    }

    public function messages()
    {
        return [
            'nick.required' => 'El parametro :attribute es requerido',
            "password.required" => "El parametro :attribute es requerido"
        ];
    }
}
