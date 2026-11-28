<?php

namespace App\Http\Requests;

class RegisterRequest extends ApiFormRequest
{
    protected $stopOnFirstFailure = true;

    protected $subject = 'Error register';

    protected $endpoint = 'RegisterApi';

    public function rules()
    {
        return [
            'name' => 'required|min:3|max:50',
            'nick' => 'required|max:50|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El parametro :attribute es requerido',
            'nick.required' => 'El parametro :attribute es requerido',
            'nick.unique' => 'El parametro :attribute ya está registrado',
            'email.required' => 'El parametro :attribute es requerido',
            'email.email' => 'El parametro :attribute no es un correo válido',
            'email.unique' => 'El parametro :attribute ya está registrado',
            "password.required" => "El parametro :attribute es requerido",
            "password.min" => "El parametro :attribute debe tener mínimo 8 caracteres"
        ];
    }
}
