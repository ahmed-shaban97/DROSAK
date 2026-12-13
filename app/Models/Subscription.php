<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use App\Enums\SubscriptionStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    use HasFactory, LogsActivity;
    use SoftDeletes;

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
public function refunds()
{
    return $this->hasMany(Refund::class);
}

public function netPaid(): float
{
    return round(
        (float) $this->payments()->sum('amount') - (float) $this->refunds()->sum('amount'),
        2
    );
}

public static function netPaidSql(): string
{
    return '(COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.subscription_id = subscriptions.id), 0)
           - COALESCE((SELECT SUM(r.amount) FROM refunds r WHERE r.subscription_id = subscriptions.id), 0))';
}

public function scopeOwing($query)
{
    return $query->whereRaw('subscriptions.price > ' . self::netPaidSql());
}
}
