<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,
            GroupsSeeder::class,
            ParentsStudentsSeeder::class,
            ContentSeeder::class,
            AssignmentsSeeder::class,
            AttendanceSeeder::class,
            GradesSeeder::class,
            SubscriptionsPaymentsSeeder::class,
            NotificationsSeeder::class,
            ActivityLogsSeeder::class,
        ]);
    }
}
