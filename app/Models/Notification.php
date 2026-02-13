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
