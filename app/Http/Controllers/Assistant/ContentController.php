<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\ContentTypeEnum;
use App\Enums\NotificationTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Group;
use App\Services\NotificationService;
use App\Traits\HasTeacherContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContentController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    // Groups index
    public function groupsIndex()
    {
        $teacher = $this->getTeacher();

        $groups = Group::with('teacher', 'students.user')
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('assistant.contents.groups_index', compact('groups'));
    }

    // Contents list
    public function index(Group $group)
    {
        $this->authorizeGroup($group);

        $contents = $group->contents()
            ->with('uploadedBy')
            ->latest()
            ->get();

        return view('assistant.contents.index', compact('group', 'contents'));
    }

    // Create form
    public function create(Group $group)
    {
        $this->authorizeGroup($group);

        $types = ContentTypeEnum::cases();

        return view('assistant.contents.create', compact('group', 'types'));
    }

    // Store
    public function store(Request $request, Group $group)
    {
        $this->authorizeGroup($group);

        $teacher = $this->getTeacher();

        $request->validate([
            'title'     => 'required|string|max:255',
            'type'      => 'required|in:Lesson,Assignment,Exam',
            'file_path' => 'required|url',
            'deadline'  => ['nullable', 'date', function ($attribute, $value, $fail) {
                if ($value && Carbon::parse($value)->lessThanOrEqualTo(now())) {
                    $fail('The deadline must be a future date.');
                }
            }],
        ]);

        $deadline = in_array($request->type, ['Assignment', 'Exam'])
            ? $request->deadline
            : null;
        $content = $group->contents()->create([
            'title'       => $request->title,
            'type'        => $request->type,
            'file_path'   => $request->file_path,
            'deadline'    => $deadline,
            'uploaded_by' => Auth::id(),
        ]);

        $students = $group->studentUsers()->filter();

        $this->notificationService->send(
            $students,
            NotificationTypeEnum::content,
            'New Content Available',
            "A new {$content->type->value} has been added: {$content->title}",
            $content
        );

        if ($content->deadline) {
            $this->notificationService->send(
                $students,
                NotificationTypeEnum::deadline,
                'Submission Deadline',
                "The deadline for {$content->title} is {$content->deadline}",
                $content
            );
        }

        return redirect()
            ->route('assistant.groups.contents.index', $group->id)
            ->with('success', 'Content added successfully');
    }

    // Show
    public function show(Group $group, Content $content)
    {
        $this->authorizeGroup($group);

        return view('assistant.contents.show', compact('group', 'content'));
    }

    // Edit
    public function edit(Group $group, Content $content)
    {
        $this->authorizeGroup($group);

        $types = ContentTypeEnum::cases();

        return view('assistant.contents.edit', compact('group', 'content', 'types'));
    }

    // Update
    public function update(Request $request, Group $group, Content $content)
    {
        $this->authorizeGroup($group);

        $request->validate([
            'title'     => 'required|string|max:255',
            'type'      => 'required|in:Lesson,Assignment,Exam',
            'file_path' => 'required|url',
            'deadline'  => ['nullable', 'date', function ($attribute, $value, $fail) {
                if ($value && Carbon::parse($value)->lessThanOrEqualTo(now())) {
                    $fail('The deadline must be a future date.');
                }
            }],
        ]);

        $oldDeadline = $content->deadline;

        $deadline = in_array($request->type, ['Assignment', 'Exam'])
            ? $request->deadline
            : null;

        $content->update([
            'title'     => $request->title,
            'type'      => $request->type,
            'file_path' => $request->file_path,
            'deadline'  => $deadline,
        ]);

        if ($oldDeadline !== $deadline) {
            $students = $group->studentUsers()->filter();

            $this->notificationService->send(
                $students,
                NotificationTypeEnum::deadline,
                'Deadline Updated',
                "The deadline for {$content->title} has been updated.",
                $content
            );
        }

        return redirect()
            ->route('assistant.groups.contents.index', $group->id)
            ->with('success', 'Content updated successfully');
    }

    // Delete
    public function destroy(Group $group, Content $content)
    {
        $this->authorizeGroup($group);

        $students = $group->studentUsers()->filter();

        $this->notificationService->send(
            $students,
            NotificationTypeEnum::content,
            'Content Removed',
            "The content {$content->title} has been removed.",
            $content
        );

        $content->delete();

        return redirect()
            ->route('assistant.groups.contents.index', $group->id)
            ->with('success', 'Content deleted successfully');
    }

    // Helper function (important)
    private function authorizeGroup(Group $group): void
    {
        $teacherId = $this->getTeacherId();

        if ($group->teacher_id !== $teacherId) {
            abort(403);
        }
    }
}
