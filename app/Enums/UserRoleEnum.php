<?php

namespace App\Enums;

enum UserRoleEnum : int
{
    case STUDENT = 1;
    case TEACHER = 2;
    case ASSISTANT = 3;
    case PARENT = 4;
    case ADMIN = 5;


    public function label(){
        return match($this){
            self::STUDENT => 'student',
            self::ADMIN => 'admin',
            self::ASSISTANT => 'assistant',
            self::PARENT => 'parent',
            self::TEACHER => 'teacher',
        };
    }
}