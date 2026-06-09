<?php

namespace Modules\Central\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                  => 'required|string|max:100',
            'email'                 => 'nullable|email|max:255',
            'admin_name'            => 'required|string|max:100',
            'admin_email'           => 'required|email|max:255',
            'admin_password'        => 'required|string|min:8|confirmed',
            'admin_password_confirmation' => 'required|string',
        ];
    }
}
