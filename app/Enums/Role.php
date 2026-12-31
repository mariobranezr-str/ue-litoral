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

    public function isStaff(): bool
    {
        return $this !== self::Student;
    }

    /**
     * La administración ve los datos de todos los menores.
     */
    public function requiresTwoFactor(): bool
    {
        return $this === self::Superadmin || $this === self::Administrator;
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
