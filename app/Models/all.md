<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory;
    public function user(){
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssignmentSubmission extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'content_id',
        'student_id',
        'file_path',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('assignment_submissions')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Assignment submission was {$eventName}"
            );
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Assistant extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
        'teacher_id',
    ];

    /* ----------------- Activity Log ----------------- */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['user_id', 'teacher_id']) // log only key fields
            ->logOnlyDirty() // log old / new values only when changed
            ->dontSubmitEmptyLogs()
            ->useLogName('assistant')
            ->setDescriptionForEvent(fn (string $eventName) =>
                "Assistant record was {$eventName}"
            );
    }

    /* ----------------- Relations ----------------- */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /* ----------------- Helper Queries ----------------- */
    public function groups()
    {
        return $this->teacher->groups();
    }

    public function students()
    {
        return Student::whereHas('groups', function ($q) {
            $q->where('teacher_id', $this->teacher_id);
        });
    }

    public function subscriptions()
    {
        return Subscription::whereIn(
            'group_id',
            $this->groups()->pluck('id')
        );
    }

    public function payments()
    {
        return Payment::whereIn(
            'group_id',
            $this->groups()->pluck('id')
        );
    }
}
<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use App\Enums\AttendanceStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'student_id',
        'group_id',
        'date',
        'status',
        'recorded_by',
    ];

    /* ----------------- Activity Log ----------------- */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'student_id',
                'group_id',
                'date',
                'status',
                'recorded_by',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('attendance')
            ->setDescriptionForEvent(fn(string $eventName) =>
                "Attendance record was {$eventName}"
            );
    }

    /* ----------------- Casts ----------------- */
    protected $casts = [
        'status' => AttendanceStatusEnum::class,
        'date'   => 'date',
    ];

    /* ----------------- Relations ----------------- */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function assistant()
    {
        return $this->belongsTo(Assistant::class, 'recorded_by');
    }
}
<?php
namespace App\Models;

use App\Enums\ContentTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Content extends Model
{
use HasFactory, LogsActivity;

protected $fillable = [
'group_id',
'type',
'title',
'file_path',
'uploaded_by',
'deadline', // لازم تضيف الحقل هنا
];

protected $casts = [
'type' => ContentTypeEnum::class,
'deadline' => 'datetime', // مهم عشان نقدر نستخدم format() و مقارنة الوقت
];

// ==== Helpers للديدلاين ====
public function hasDeadline(): bool
{
return !is_null($this->deadline);
}

public function isExpired(): bool
{
return $this->hasDeadline() && $this->deadline->isPast();
}

// ==== Relations ====
public function group()
{
return $this->belongsTo(Group::class);
}

public function submissions()
{
return $this->hasMany(AssignmentSubmission::class);
}

public function uploadedBy()
{
return $this->belongsTo(Assistant::class, 'uploaded_by');
}

public function grades()
{
return $this->hasMany(Grade::class);
}

public function assignmentSubmissions()
{
return $this->hasMany(AssignmentSubmission::class);
}

// ==== Activity log ====
public function getActivitylogOptions(): LogOptions
{
return LogOptions::defaults()
->logOnly([
'group_id',
'type',
'title',
'file_path',
'uploaded_by',
'deadline', // سجل التعديلات
])
->logOnlyDirty()
->dontSubmitEmptyLogs()
->useLogName('content')
->setDescriptionForEvent(
fn(string $eventName) => "Content was {$eventName}"
);
}
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Grade extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'student_id',
        'group_id',
        'content_id',
        'score',
        'recorded_by',
        'updated_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'student_id',
                'group_id',
                'content_id',
                'score',
                'recorded_by',
                'updated_by',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('grade')
            ->setDescriptionForEvent(fn(string $eventName) => "Grade was {$eventName}");
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(Assistant::class, 'recorded_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(Teacher::class, 'updated_by');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Grade extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'student_id',
        'group_id',
        'content_id',
        'score',
        'recorded_by',
        'updated_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'student_id',
                'group_id',
                'content_id',
                'score',
                'recorded_by',
                'updated_by',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('grade')
            ->setDescriptionForEvent(fn(string $eventName) => "Grade was {$eventName}");
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(Assistant::class, 'recorded_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(Teacher::class, 'updated_by');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Group extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'teacher_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name',
                'teacher_id',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('group')
            ->setDescriptionForEvent(fn(string $eventName) => "Group was {$eventName}");
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'group_student');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function contents()
    {
        return $this->hasMany(Content::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
public function studentUsers()
{
    return $this->students->map->user;
}

}
<?php

namespace App\Models;

use App\Enums\NotificationTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $casts = [
        'type' => NotificationTypeEnum::class,
        'is_read' => 'boolean',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'notifiable_type',
        'notifiable_id',
        'is_read',
        'read_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notifiable()
    {
        return $this->morphTo();
    }


    
    public function markAsRead()
{
    $this->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}

public function scopeUnread($query)
{
    return $query->where('is_read', false);
}

}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ParentModel extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'parents';

    protected $fillable = [
        'user_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'user_id',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('parent')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Parent was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class,'parent_id');
    }
}
<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Payment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'subscription_id',
        'student_id',
        'group_id',
        'amount',
        'receipt_path',
        'payment_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'status'       => PaymentStatusEnum::class,
        'payment_date' => 'date',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'subscription_id',
                'student_id',
                'group_id',
                'amount',
                'payment_date',
                'receipt_path',
                'status',
                'notes',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('payment')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Payment was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Schedule extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'group_id',
        'day',
        'start_at',
        'end_at',
    ];

    protected $casts = [
        'start_at' => 'datetime:H:i',
        'end_at'   => 'datetime:H:i',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'group_id',
                'day',
                'start_at',
                'end_at',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('schedule')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Schedule was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Student extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'user_id',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('student')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Student was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(ParentModel::class,"parent_id");
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_student');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function assignmentSubmissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }




    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */
    public function attendanceToday($group_id)
    {
        return $this->attendances()
            ->where('group_id', $group_id)
            ->whereDate('date', now())
            ->first();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Enums\SubscriptionStatusEnum;

class Subscription extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'student_id',
        'group_id',
        'price',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'status'     => SubscriptionStatusEnum::class,
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'student_id',
                'group_id',
                'price',
                'start_date',
                'end_date',
                'status',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('subscription')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Subscription was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Teacher extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'user_id',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('teacher')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Teacher was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assistants()
    {
        return $this->hasMany(Assistant::class);
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }



}
<?php

namespace App\Models;

use App\Enums\UserRoleEnum;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, LogsActivity;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'role' => UserRoleEnum::class,
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | Activity Log
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name',
                'phone',
                'email',
                'role',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('user')
            ->setDescriptionForEvent(
                fn (string $eventName) => "User was {$eventName}"
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function assistant()
    {
        return $this->hasOne(Assistant::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function parent()
    {
        return $this->hasOne(ParentModel::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
