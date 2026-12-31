<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Impide repetir la contraseña actual (la inicial incluida) o usar el nombre de usuario.
 */
class AcceptablePassword implements ValidationRule
{
    public function __construct(private readonly User $user) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        if (Str::contains($value, $this->user->username, ignoreCase: true)) {
            $fail('validation.password_has_username')->translate();
        }

        if (Hash::check($value, $this->user->password)) {
            $fail('validation.password_unchanged')->translate();
        }
    }
}
