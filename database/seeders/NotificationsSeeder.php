<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Notification;

class NotificationsSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(fn ($user) =>
            Notification::factory()->count(3)->create([
                'user_id' => $user->id
            ])
        );
    }
}