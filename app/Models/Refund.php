<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Refund extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'payment_id',
        'subscription_id',
        'student_id',
        'group_id',
        'amount',
        'refund_date',
        'reason',
        'recorded_by',
    ];

    protected $casts = [
        'refund_date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'payment_id',
                'subscription_id',
                'student_id',
                'group_id',
                'amount',
                'refund_date',
                'reason',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('refund')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Refund was {$eventName}"
            );
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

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

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
