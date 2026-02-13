<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grade extends Model
{
    use HasFactory, LogsActivity;
    use SoftDeletes;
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
