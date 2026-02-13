<?php

namespace App\Http\Controllers\Student;

use App\Models\Group;
use App\Models\Content;
use Illuminate\Http\Request;
use App\Enums\NotificationTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;


class AssignmentSubmissionController extends Controller
{

public function store(Request $request, Group $group, Content $content, NotificationService $notificationService)
{
    $student = Auth::user()->student;

    abort_unless($student->groups->contains($group->id), 403);

    abort_unless(
        in_array($content->type->value, ['Assignment', 'Exam']),
        403
    );

    if ($content->isExpired()) {
        return back()->withErrors([
            'file_path' => 'Deadline has passed. Submission is locked.'
        ]);
    }

    $request->validate([
        'file_path' => ['required', 'url'],
    ]);

    $submission = AssignmentSubmission::withTrashed()
        ->where('student_id', $student->id)
        ->where('content_id', $content->id)
        ->first();

    if ($submission) {
        $submission->restore();
        $submission->update([
            'file_path'    => $request->file_path,
            'submitted_at' => now(),
        ]);
    } else {
        $submission = AssignmentSubmission::create([
            'student_id'   => $student->id,
            'content_id'   => $content->id,
            'file_path'    => $request->file_path,
            'submitted_at' => now(),
        ]);
    }

    $teacherUser = optional($group->teacher)->user;

    if ($teacherUser) {
        $notificationService->send(
            $teacherUser,
            NotificationTypeEnum::submission,
            'Assignment Submitted',
            $student->user->name . ' submitted the assignment: ' . $content->title,
            $submission
        );
    }

    if ($group->teacher) {
        foreach ($group->teacher->assistants as $assistant) {
            $assistantUser = $assistant->user;

            if ($assistantUser) {
                $notificationService->send(
                    $assistantUser,
                    NotificationTypeEnum::submission,
                    'Assignment Submitted',
                    $student->user->name . ' submitted the assignment: ' . $content->title,
                    $submission
                );
            }
        }
    }

    return back()->with('success', 'Submission saved successfully.');
}

}
