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
    public function refunds()
{
    return $this->hasMany(Refund::class);
}

public function getRefundableAmountAttribute(): float
{
    $refunded = $this->relationLoaded('refunds')
        ? $this->refunds->sum('amount')
        : $this->refunds()->sum('amount');

    return round((float) $this->amount - (float) $refunded, 2);
}
}
