<?php

namespace App\Http\Requests\Admin;

use App\Concerns\ProfileValidationRules;
use App\Enums\Role;
use App\Models\Course;
use App\Models\SchoolYear;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Alta y edición de una cuenta. El rol se elige al crearla y después no cambia. El permiso sobre
 * la cuenta lo comprueba la política en la ruta.
 */
class UserRequest extends FormRequest
{
    use ProfileValidationRules;

    protected function prepareForValidation(): void
    {
        foreach (['username', 'email'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => Str::lower($this->input($field))]);
            }
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $account = $this->account();

        return [
            ...($account === null ? ['role' => ['required', Rule::enum(Role::class)->only($this->user()->role()?->manageableRoles() ?? [])]] : []),
            'name' => $this->nameRules(),
            // Sin «@»: el ingreso acepta usuario o correo y no deben poder confundirse.
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9]+([._-][a-z0-9]+)*$/', Rule::unique(User::class)->ignore($account)],
            ...$this->roleRules($account),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.regex' => __('ui.users.username_format'),
            'guardian_phone.regex' => __('ui.users.phone_format'),
        ];
    }

    public function role(): ?Role
    {
        return $this->account()?->role() ?? $this->enum('role', Role::class);
    }

    /**
     * @return array<string, array<mixed>>
     */
    private function roleRules(?User $account): array
    {
        return match ($this->role()) {
            Role::Student => [
                // Inscribe al crear la cuenta. Después se cambia desde la inscripción.
                ...($account === null ? ['course_id' => ['nullable', 'integer', Rule::exists(Course::class, 'id')->where('school_year_id', SchoolYear::active()?->id)]] : []),
                'email' => ['prohibited'],
                'birth_date' => ['nullable', 'date_format:Y-m-d', 'after:1950-01-01', 'before:today'],
                'guardian_name' => ['nullable', 'string', 'max:255'],
                'guardian_phone' => ['nullable', 'string', 'regex:/^\+?[0-9][0-9 -]{5,18}$/'],
            ],
            Role::Teacher => [
                'email' => $this->emailRules($account?->id),
                'hired_on' => ['nullable', 'date_format:Y-m-d', 'after:1950-01-01', 'before:+1 year'],
            ],
            default => ['email' => $this->emailRules($account?->id)],
        };
    }

    private function account(): ?User
    {
        $user = $this->route('user');

        return $user instanceof User ? $user : null;
    }
}
