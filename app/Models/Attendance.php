<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use App\Enums\AttendanceStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory, LogsActivity;
        use SoftDeletes;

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
