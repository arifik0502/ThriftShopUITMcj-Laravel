<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Replaces the "register" branch inside login.php. Original had two
 * competing signup forms with two different password policies (see
 * signup.php, min 6 chars, vs this flow, min 8 + mixed case + number);
 * this is the flow that's kept (it's the one with UiTM email validation
 * and email verification, so it's the only one that made sense to keep).
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email'), $this->emailDomainRule()],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
        ];
    }

    protected function emailDomainRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) {
            $isAdmin = str_contains($value, config('thriftshop.admin_email_domain'));
            $isStudent = str_contains($value, config('thriftshop.student_email_domain'));

            if (! $isAdmin && ! $isStudent) {
                $fail('Only '.config('thriftshop.student_email_domain').' student emails are allowed to register.');
            }
        };
    }

    public function messages(): array
    {
        return [
            'password.mixed_case' => 'Password must contain at least one uppercase and one lowercase letter.',
            'password.numbers' => 'Password must contain at least one number.',
        ];
    }
}
