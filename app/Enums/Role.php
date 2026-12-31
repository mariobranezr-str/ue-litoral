<?php

namespace App\Enums;

enum Role: string
{
    public const STAFF_PASSWORD_LENGTH = 12;

    public const STUDENT_PASSWORD_LENGTH = 8;

    case Superadmin = 'superadmin';
    case Administrator = 'administrator';
    case Teacher = 'teacher';
    case Student = 'student';

    /**
     * Ruta del panel al que entra cada rol.
     */
    public function homeRoute(): string
    {
        return match ($this) {
            self::Superadmin, self::Administrator => 'admin.dashboard',
            self::Teacher => 'teacher.dashboard',
            self::Student => 'student.dashboard',
        };
    }

    /**
     * Roles cuyas cuentas puede crear y administrar.
     *
     * @return list<self>
     */
    public function manageableRoles(): array
    {
        return match ($this) {
            self::Superadmin => [self::Administrator, self::Teacher, self::Student],
            self::Administrator => [self::Teacher, self::Student],
            self::Teacher, self::Student => [],
        };
    }

    public function isAdministration(): bool
    {
        return $this === self::Superadmin || $this === self::Administrator;
    }

    public function isStaff(): bool
    {
        return $this !== self::Student;
    }

    /**
     * La administración ve los datos de todos los menores.
     */
    public function requiresTwoFactor(): bool
    {
        return $this->isAdministration();
    }

    public function allowsTwoFactor(): bool
    {
        return $this->isStaff();
    }

    public function allowsPasskeys(): bool
    {
        return $this->isStaff();
    }

    /**
     * Los estudiantes recuperan su contraseña en secretaría.
     */
    public function recoversPasswordByEmail(): bool
    {
        return $this->isStaff();
    }

    public function minimumPasswordLength(): int
    {
        return $this->isStaff() ? self::STAFF_PASSWORD_LENGTH : self::STUDENT_PASSWORD_LENGTH;
    }
}
