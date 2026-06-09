<?php

namespace Modules\Core\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name'     => 'required|string|max:100',
            'email'    => "required|email|max:255|unique:tenant.users,email,{$userId}",
            'password' => 'nullable|string|min:8',
            'role_id'  => 'nullable|exists:tenant.roles,id',
        ];
    }
}
