<?php

namespace App\Http\Controllers\Student;

use App\Enums\NotificationTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssignmentSubmissionRequest;
use App\Models\AssignmentSubmission;
use App\Models\Content;
use App\Models\Group;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class AssignmentSubmissionController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function store(
        StoreAssignmentSubmissionRequest $request,
        Group $group,
        Content $content
    ) {
        $student = Auth::user()->student;

        // Student must belong to this group
        abort_unless(
            $student->groups->contains($group->id),
            403
        );

        // Content must belong to this group
        abort_unless(
            $content->group_id === $group->id,
            403
        );

        // Only assignments and exams can be submitted
        abort_unless(
            in_array($content->type->value, ['Assignment', 'Exam']),
            403
        );

        // Deadline check
        if ($content->isExpired()) {
            return back()->withErrors([
                'file_path' => 'Deadline has passed. Submission is locked.',
            ]);
        }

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
            $this->notificationService->send(
                $teacherUser,
                NotificationTypeEnum::submission,
                'Assignment Submitted',
                $student->user->name . ' submitted the assignment: ' . $content->title,
                $submission
            );
        }

        if ($group->teacher) {
            foreach ($group->teacher->assistants as $assistant) {
                if ($assistant->user) {
                    $this->notificationService->send(
                        $assistant->user,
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
