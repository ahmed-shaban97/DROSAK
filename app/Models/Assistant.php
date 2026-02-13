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