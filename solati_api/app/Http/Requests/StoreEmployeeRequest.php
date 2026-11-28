<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends ApiFormRequest
{
    protected $subject = 'Error validation Employee';

    protected $endpoint = 'StoreEmployee';

    public function rules(): array
    {
        return [
            'document' => [
                'required',
                'max:20',
                Rule::unique('employees')->ignore($this->route('employee'))
            ],
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'address' => 'required|max:255',
            'phone' => 'required|max:30',
            'birthday' => 'required|date|before:today',
            'id_companies' => 'required|integer|exists:companies,id'
        ];
    }

    public function messages()
    {
        return [
            'document.required' => 'El parametro :attribute es requerido',
            'document.unique' => 'El parametro :attribute ya está registrado',
            'first_name.required' => 'El parametro :attribute es requerido',
            'last_name.required' => 'El parametro :attribute es requerido',
            'address.required' => 'El parametro :attribute es requerido',
            'phone.required' => 'El parametro :attribute es requerido',
            'birthday.required' => 'El parametro :attribute es requerido',
            'birthday.date' => 'El parametro :attribute no tiene un tipo de fecha permitido',
            'birthday.before' => 'El parametro :attribute debe ser una fecha anterior a hoy',
            "id_companies.required" => "El parametro :attribute es requerido",
            "id_companies.exists" => "El parametro :attribute no existe",
        ];
    }
}
