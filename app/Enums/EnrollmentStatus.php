<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Active = 'active';
    case Withdrawn = 'withdrawn';
    case Transferred = 'transferred';
}
