<?php

namespace App\Enums;

enum AttendanceStatusEnum :int
{
    case absent = 0;
    case present = 1;
}