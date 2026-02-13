<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\{Group, Content, Grade, AssignmentSubmission};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;
use App\Enums\NotificationTypeEnum;

class GradeController extends Controller
{
    public function index(Group $group, Content $content)
    {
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
        $assistant = Auth::user()->assistant;

        // التأكد من وجود Scores
        if (!is_array($request->scores) || empty($request->scores)) {
            return back()->withErrors(['scores' => 'No grades provided']);
        }

        $notificationService = new NotificationService();

        foreach ($request->scores as $student_id => $score) {
            // حفظ أو تعديل الدرجة
            $grade = Grade::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'content_id' => $content->id,
                ],
                [
                    'group_id'   => $group->id,
                    'score'      => $score ?? 0,
                    'recorded_by'=> $assistant->id,
                ]
            );

            // جلب الـ student User بطريقة آمنة
            $studentUser = optional($grade->student)->user;

            // ارسال Notification للطالب
            if ($studentUser) {
                $notificationService->send(
                    $studentUser,
                    NotificationTypeEnum::grade,
                    'Grade Released',
                    "Your grade for {$content->title} has been recorded: {$score}",
                    ['grade_id' => $grade->id, 'content_id' => $content->id]
                );
            }
        }

        return to_route('assistant.groups.contents.index', [
            'group'   => $group,
            'content' => $content
        ])->with('success', 'Grades saved successfully');
    }
}
