<?php

namespace App\Enums;


enum NotificationTypeEnum : int
{
    case attendance = 1;
    case grade = 2;
    case content = 3;
    case deadline = 4;
    case payment = 5;
    case subscription = 6;
    case submission = 7;
    case group_added = 8;
    case parent_linked = 9;
    case schedule = 10;

}
