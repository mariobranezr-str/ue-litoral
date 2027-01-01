<?php

namespace App\Models;

use App\Enums\Role;
use App\Support\Demo;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string|null $email
 * @property string $password
 * @property bool $must_change_password
 * @property Carbon|null $password_changed_at
 * @property bool $is_active
 * @property Carbon|null $last_login_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, SoftDeletes, TwoFactorAuthenticatable;

    /**
     * El ingreso compara en minúsculas, así que se guarda siempre en minúsculas.
     *
     * @return Attribute<string, string>
     */
    protected function username(): Attribute
    {
        return Attribute::set(fn (string $value) => Str::lower($value));
    }

    /**
     * @return Attribute<string|null, string|null>
     */
    protected function email(): Attribute
    {
        return Attribute::set(fn (?string $value) => $value === null ? null : Str::lower($value));
    }

    /**
     * @return HasOne<Student, $this>
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * @return HasOne<Teacher, $this>
     */
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Busca por nombre, usuario o código, sin distinguir mayúsculas ni tildes.
     *
     * @param  Builder<User>  $query
     */
    public static function search(Builder $query, string $search): void
    {
        $pattern = '%'.addcslashes(Str::ascii(trim($search)), '%_\\').'%';

        $query->where(fn (Builder $query) => $query
            ->whereRaw("translate(users.name, 'áéíóúüñÁÉÍÓÚÜÑ', 'aeiouunAEIOUUN') ilike ?", [$pattern])
            ->orWhereLike('username', $pattern)
            ->orWhereHas('student', fn (Builder $query) => $query->whereLike('student_code', $pattern))
            ->orWhereHas('teacher', fn (Builder $query) => $query->whereLike('employee_code', $pattern)));
    }

    /**
     * Cada cuenta tiene un solo rol. Sin rol, no se concede nada opcional.
     */
    public function role(): ?Role
    {
        return Role::tryFrom((string) $this->getRoleNames()->first());
    }

    public function requiresTwoFactor(): bool
    {
        return ! Demo::enabled() && ($this->role()?->requiresTwoFactor() ?? false);
    }

    public function allowsTwoFactor(): bool
    {
        return ! Demo::enabled() && ($this->role()?->allowsTwoFactor() ?? false);
    }

    public function allowsPasskeys(): bool
    {
        return ! Demo::enabled() && ($this->role()?->allowsPasskeys() ?? false);
    }

    public function minimumPasswordLength(): int
    {
        return $this->role()?->minimumPasswordLength() ?? Role::STAFF_PASSWORD_LENGTH;
    }

    public function passwordRule(): Password
    {
        $rule = Password::min($this->minimumPasswordLength());

        // En producción se rechazan además las contraseñas aparecidas en filtraciones.
        return app()->isProduction() ? $rule->uncompromised() : $rule;
    }

    /**
     * La persona eligió su propia contraseña: la inicial deja de valer.
     */
    public function changePassword(string $password): void
    {
        $this->forceFill([
            'password' => $password,
            'must_change_password' => false,
            'password_changed_at' => now(),
        ])->save();
    }

    /**
     * Solo el personal activo recupera por correo; el resto pasa por secretaría.
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        if ($this->is_active && $this->role()?->recoversPasswordByEmail()) {
            parent::sendPasswordResetNotification($token);
        }
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'password_changed_at' => 'datetime',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
