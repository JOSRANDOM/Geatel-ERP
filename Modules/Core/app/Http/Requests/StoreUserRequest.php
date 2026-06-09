<?php

namespace Modules\Core\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:tenant.users,email',
            'password' => 'required|string|min:8',
            'role_id'  => 'nullable|exists:tenant.roles,id',
        ];
    }
}
