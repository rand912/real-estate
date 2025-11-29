<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            
            'name' => ['required', 'string'],
            'phone' => ['required', 'numeric', 'digits:10', 'starts_with:09'],
            'password' => ['required', 'min:8'],
            'type' => ['required', new Enum(UserTypeEnum::class)],
            'address' => ['string'],

        ];
    }
}

