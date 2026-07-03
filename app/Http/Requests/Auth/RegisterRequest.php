<?php

namespace App\Http\Requests\Auth;

use App\Services\AuthSecurityService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:usuarios,usu_email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @throws ValidationException
     */
    public function assertSecurityChecks(): void
    {
        app(AuthSecurityService::class)->assertLoginAllowed($this);
    }
}
