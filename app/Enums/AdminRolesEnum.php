<?php

namespace App\Enums;

enum AdminRolesEnum : int
{
    case SUPER_ADMIN = 1;
    case DOCTOR = 2;
    case ADMIN = 3;

}