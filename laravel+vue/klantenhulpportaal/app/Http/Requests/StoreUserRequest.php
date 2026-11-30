<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|regex:^[a-zA-Z ]+$^',
            'last_name' => 'required|string|regex:^[a-zA-Z ]+$^',
            'email' => 'required|email',
            'phone_number' => 'required|numeric|digits_between:10, 15',
            'password' => 'required|alphanum|confirmed',
        ];
    }
}
