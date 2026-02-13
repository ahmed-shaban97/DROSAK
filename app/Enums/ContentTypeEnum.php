<?php

namespace App\Enums;

enum ContentTypeEnum : string
{
    case Lesson = 'Lesson';
    case Assignment = 'Assignment';
    case Exam  = 'Exam';
}