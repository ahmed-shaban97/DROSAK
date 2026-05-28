<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\{Group, Content, Grade, AssignmentSubmission};
use App\Services\NotificationService;
use App\Enums\NotificationTypeEnum;
use App\Traits\HasTeacherContext;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Group $group, Content $content)
    {
        $this->authorizeGroup($group);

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

    public function store(Request $request, Group $group, Content $content)
    {
        $this->authorizeGroup($group);

        if (!is_array($request->scores) || empty($request->scores)) {
            return back()->withErrors(['scores' => 'No grades provided']);
        }

        $teacherId = $this->getTeacherId();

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

            $studentUser = optional($grade->student)->user;

            if ($studentUser) {
                $this->notificationService->send(
                    $studentUser,
                    NotificationTypeEnum::grade,
                    'Grade Released',
                    "Your grade for {$content->title} has been recorded: {$score}",
                    $content  // الزرار يوديه على الـ content في صفحة الجروب
                );
            }
        }

        return to_route('assistant.groups.contents.index', [
            'group'   => $group,
            'content' => $content,
        ])->with('success', 'Grades saved successfully');
    }

    private function authorizeGroup(Group $group): void
    {
        if ($group->teacher_id !== $this->getTeacherId()) {
            abort(403);
        }
    }
}
