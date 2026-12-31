<?php

namespace App\Enums;

enum Role: string
{
    case Superadmin = 'superadmin';
    case Administrator = 'administrator';
    case Teacher = 'teacher';
    case Student = 'student';
}
