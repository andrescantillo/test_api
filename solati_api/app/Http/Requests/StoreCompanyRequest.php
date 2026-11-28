<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreCompanyRequest extends ApiFormRequest
{
    protected $subject = 'Error validation company';

    protected $endpoint = 'StoreCompany';

    public function rules(): array
    {
        return [
            'nit' => [
                'required',
                'max:20',
                Rule::unique('companies')->ignore($this->route('company'))
            ],
            'name' => 'required|max:255',
            'address' => 'required|max:255',
            'phone' => 'required|max:30',
        ];
    }

    public function messages()
    {
        return [
            'nit.required' => 'El parametro :attribute es requerido',
            'nit.unique' => 'El parametro :attribute ya está registrado',
            'name.required' => 'El parametro :attribute es requerido',
            'address.required' => 'El parametro :attribute es requerido',
            'phone.required' => 'El parametro :attribute es requerido',
        ];
    }
}
