<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\Group;
use App\Models\Content;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\Notification;
use App\Models\ParentModel;
use App\Models\AssignmentSubmission;
use App\Enums\ContentTypeEnum;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* =========================
         * 1. Admins
         * ========================= */
        User::factory()->count(3)->admin()->create()->each(function ($user) {
            Admin::factory()->create(['user_id' => $user->id]);
        });

        /* =========================
         * 2. Teachers + Groups + Assistants
         * ========================= */
        User::factory()->count(5)->teacher()->create()->each(function ($user) {

            $teacher = Teacher::factory()->create([
                'user_id' => $user->id
            ]);

            Group::factory()->count(3)->create([
                'teacher_id' => $teacher->id
            ]);

            Assistant::factory()->count(3)->create([
                'teacher_id' => $teacher->id
            ]);
        });

        $groups     = Group::all();
        $assistants = Assistant::all();

        /* =========================
         * 3. Content
         * ========================= */
        foreach ($groups as $group) {

            $assistant = $assistants
                ->where('teacher_id', $group->teacher_id)
                ->random();

            Content::factory()->count(5)->create([
                'group_id'    => $group->id,
                'uploaded_by' => $assistant->id,
                'type'        => ContentTypeEnum::Lesson,
            ]);

            Content::factory()->count(4)->create([
                'group_id'    => $group->id,
                'uploaded_by' => $assistant->id,
                'type'        => ContentTypeEnum::Assignment,
            ]);

            Content::factory()->count(3)->create([
                'group_id'    => $group->id,
                'uploaded_by' => $assistant->id,
                'type'        => ContentTypeEnum::Exam,
            ]);
        }

        /* =========================
         * 4. Students + Groups
         * ========================= */
        $students = Student::factory()->count(50)->create();

        foreach ($students as $student) {

            $groupsToJoin = $groups->shuffle()->take(3);

            foreach ($groupsToJoin as $group) {

                $student->groups()->syncWithoutDetaching($group->id);

                $contents = Content::where('group_id', $group->id)->get();

                foreach ($contents as $content) {

                    if (
                        in_array($content->type, [ContentTypeEnum::Assignment, ContentTypeEnum::Exam])
                        && rand(0, 1)
                    ) {
                        AssignmentSubmission::factory()->create([
                            'student_id' => $student->id,
                            'content_id' => $content->id,
                        ]);

                        Grade::create([
                            'student_id'  => $student->id,
                            'group_id'    => $group->id,
                            'content_id'  => $content->id,
                            'score'       => rand(0, 10),
                            'recorded_by' => $assistants
                                ->where('teacher_id', $group->teacher_id)
                                ->random()
                                ->user_id,
                        ]);
                    }
                }

                // Parent
                if (!$student->parent_id) {
                    $parentUser = User::factory()->parent()->create();
                    $parent = ParentModel::factory()->create([
                        'user_id' => $parentUser->id
                    ]);

                    $student->update([
                        'parent_id' => $parent->id
                    ]);
                }
            }
        }

        /* =========================
         * 5. Subscriptions + Payments
         * ========================= */
        foreach ($students as $student) {
            foreach ($student->groups as $group) {

                $subscription = Subscription::factory()->create([
                    'student_id' => $student->id,
                    'group_id'   => $group->id
                ]);

                Payment::factory()->create([
                    'student_id'      => $student->id,
                    'group_id'        => $group->id,
                    'subscription_id' => $subscription->id,
                    'amount'          => $subscription->price,
                ]);
            }
        }

/* =========================
 * 6. Attendance (70% حضور)
 * ========================= */
foreach ($students as $student) {
    foreach ($student->groups as $group) {

        $days = collect(range(1, 60));          // آخر 60 يوم
        $presentCount = (int) round($days->count() * 0.7); // 70%

        // نختار أيام الحضور
        $presentDays = $days->shuffle()->take($presentCount)->values();

        foreach ($days as $day) {

            Attendance::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'group_id'   => $group->id,
                    'date'       => now()->subDays($day)->toDateString(),
                ],
                [
                    'status'      => $presentDays->contains($day) ? 1 : 0, // 1 حضور / 0 غياب
                    'recorded_by' => $assistants
                        ->where('teacher_id', $group->teacher_id)
                        ->random()
                        ->user_id,
                ]
            );
        }
    }
}


        /* =========================
         * 7. Notifications
         * ========================= */
        User::all()->each(function ($user) {
            Notification::factory()->count(5)->create([
                'user_id' => $user->id
            ]);
        });

        /* =========================
         * 8. Schedules
         * ========================= */
        Group::all()->each(function ($group) {

            collect(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'])
                ->shuffle()
                ->take(2)
                ->each(function ($day) use ($group) {

                    $start = rand(8, 16);

                    Schedule::factory()->create([
                        'group_id' => $group->id,
                        'day'      => $day,
                        'start_at' => sprintf('%02d:00:00', $start),
                        'end_at'   => sprintf('%02d:00:00', $start + rand(1, 2)),
                    ]);
                });
        });
    }
}