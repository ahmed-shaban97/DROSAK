<?php

namespace App\Services;

use App\Models\Notification;
use App\Enums\NotificationTypeEnum;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public function send(
        User|int|array|Collection $users,
        NotificationTypeEnum $type,
        string $title,
        string $message,
        $notifiable = null
    ) {
        // لو notifiable مش object يبقى null
        if (!is_object($notifiable)) {
            $notifiable = null;
        }

        // User واحد أو ID
        if ($users instanceof User || is_int($users)) {
            return $this->createNotification(
                $users instanceof User ? $users->id : $users,
                $type,
                $title,
                $message,
                $notifiable
            );
        }

        // Array أو Collection
        foreach ($users as $user) {
            if ($user instanceof User) {
                $this->createNotification(
                    $user->id,
                    $type,
                    $title,
                    $message,
                    $notifiable
                );
            }
        }

        return true;
    }

    protected function createNotification(
        int $userId,
        NotificationTypeEnum $type,
        string $title,
        string $message,
        $notifiable
    ) {
        return Notification::create([
            'user_id'         => $userId,
            'type'            => $type,
            'title'           => $title,
            'message'         => $message,
            'notifiable_type' => $notifiable ? get_class($notifiable) : null,
            'notifiable_id'   => $notifiable?->id,
        ]);
    }
}
