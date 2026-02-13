<?php

namespace App\Enums;

enum AdminRolesEnum : int
{
    case SUPER_ADMIN = 1;
    case DOCTOR = 2;
    case ADMIN = 3;

}
<?php

namespace App\Enums;

enum AttendanceStatusEnum :int
{
    case absent = 0;
    case present = 1;
}
<?php

namespace App\Enums;

enum ContentTypeEnum : string
{
    case Lesson = 'Lesson';
    case Assignment = 'Assignment';
    case Exam  = 'Exam';
}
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
}
<?php

namespace App\Enums;

enum PaymentStatusEnum: int
{
    case paid = 1;
    case unpaid = 0;


    public function label(): string
    {
        return match ($this) {
            self::paid => 'Paid',
            self::unpaid => 'Unpaid',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::paid => 'success',
            self::unpaid => 'danger',
        };
    }
}
<?php

namespace App\Enums;

enum SubscriptionStatusEnum : int
{
    case active = 1;
    case expired = 0;
}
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
