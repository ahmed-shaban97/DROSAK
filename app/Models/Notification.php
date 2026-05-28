<?php

namespace App\Models;

use App\Enums\NotificationTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Notification extends Model
{
    use HasFactory;

    protected $casts = [
        'type'    => NotificationTypeEnum::class,
        'is_read' => 'boolean',
        'read_at' => 'datetime',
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

    /*
    |----------------------------------------------------
    | Relations
    |----------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notifiable()
    {
        return $this->morphTo();
    }

    /*
    |----------------------------------------------------
    | Actions
    |----------------------------------------------------
    */

    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /*
    |----------------------------------------------------
    | Scopes
    |----------------------------------------------------
    */

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /*
    |----------------------------------------------------
    | Smart Action URL
    |----------------------------------------------------
    | يولّد رابط تلقائي حسب نوع الـ notifiable
    */

    public function getActionUrlAttribute()
    {
        if (!$this->notifiable_type || !$this->notifiable_id) {
            return null;
        }

        $role = auth()->user()?->role?->label();

        return match ($this->notifiable_type) {

            \App\Models\Group::class => match ($role) {
                'teacher', 'assistant' => route('assistant.groups.show', $this->notifiable_id),
                'student'              => route('student.groups.show', $this->notifiable_id),
                default                => null,
            },

            \App\Models\Content::class => $this->notifiable
                ? match ($role) {
                    'teacher', 'assistant' => route('assistant.groups.contents.show', [
                        'group'   => $this->notifiable->group_id,
                        'content' => $this->notifiable_id,
                    ]),
                    'student'              => route('student.groups.contents.show', [
                        'group'   => $this->notifiable->group_id,
                        'content' => $this->notifiable_id,
                    ]),
                    default => null,
                }
                : null,

            \App\Models\Student::class => match ($role) {
                'teacher', 'assistant' => route('assistant.students.show', $this->notifiable_id),
                default                => null,
            },

            \App\Models\Payment::class => match ($role) {
                'teacher', 'assistant' => route('assistant.payments.show', $this->notifiable_id),
                default                => null,
            },

            \App\Models\Schedule::class => $this->notifiable
                ? match ($role) {
                    'teacher', 'assistant' => route('assistant.groups.show', $this->notifiable->group_id),
                    'student'              => route('student.groups.show', $this->notifiable->group_id),
                    default                => null,
                }
                : null,

            \App\Models\Subscription::class => match ($role) {
                'student' => route('student.subscriptions.index'),
                default   => null,
            },

            default => null,
        };
    }

    /*
    |----------------------------------------------------
    | Smart Button Text
    |----------------------------------------------------
    */

    public function getActionTextAttribute()
    {
        return match ($this->notifiable_type) {
            \App\Models\Group::class        => 'View Group',
            \App\Models\Content::class      => 'Open Content',
            \App\Models\Student::class      => 'View Student',
            \App\Models\Payment::class      => 'View Payment',
            \App\Models\Schedule::class     => 'View Group',
            \App\Models\Subscription::class => 'My Subscriptions',
            default                         => 'Open',
        };
    }
}
