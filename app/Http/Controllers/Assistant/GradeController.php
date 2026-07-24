<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\{Group, Content, Grade, AssignmentSubmission};
use App\Services\NotificationService;
use App\Enums\NotificationTypeEnum;
use App\Http\Requests\StoreGradeRequest;
use App\Traits\HasTeacherContext;


class GradeController extends Controller
{
    use HasTeacherContext;
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Group $group, Content $content)
    {
        $this->authorize('view', $group);
        $this->authorize('view', $content);
        abort_unless(
            in_array($content->type->value, ['Assignment', 'Exam']),
            403
        );

        $group->load('students.user');

        $submissions = AssignmentSubmission::where('content_id', $content->id)
            ->get()
            ->keyBy('student_id');

        $grades = Grade::where('content_id', $content->id)
            ->get()
            ->keyBy('student_id');

        return view('assistant.grades.index', compact(
            'group',
            'content',
            'submissions',
            'grades'
        ));
    }

    public function store(StoreGradeRequest $request, Group $group, Content $content)
    {
        $this->authorize('view', $group);
        $this->authorize('view', $content);
        $teacherId = $this->getTeacher()->id;

        foreach ($request->scores as $student_id => $score) {
            $grade = Grade::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'content_id' => $content->id,
                ],
                [
                    'group_id'    => $group->id,
                    'score'       => $score ?? 0,
                    'recorded_by' => $teacherId,
                ]
            );

            $grade->load([
                'student.user',
                'student.parent.user',
            ]);

            // Student notification
            $studentUser = $grade->student?->user;

            if ($studentUser) {
                $this->notificationService->send(
                    $studentUser,
                    NotificationTypeEnum::grade,
                    'Grade Released',
                    "Your grade for {$content->title} has been recorded: {$score}",
                    $content
                );
            }

            // Parent notification
            $parentUser = $grade->student?->parent?->user;

            if ($parentUser) {
                $this->notificationService->send(
                    $parentUser,
                    NotificationTypeEnum::grade,
                    'Grade Released',
                    "{$grade->student->user->name}'s grade for {$content->title} has been recorded: {$score}",
                    $content
                );
            }
        }

        return to_route('assistant.groups.contents.index', [
            'group' => $group,
        ])->with('success', 'Grades saved successfully');
    }
}