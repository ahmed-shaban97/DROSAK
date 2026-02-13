<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Content;
use App\Enums\ContentTypeEnum;
use App\Enums\NotificationTypeEnum;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ContentController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    // Show all groups of the assistant's teacher
    public function groupsIndex()
    {
        $assistant = Auth::user()->assistant;
        $teacherId = $assistant->teacher->id;

        $groups = Group::with('teacher', 'students.user')
            ->where('teacher_id', $teacherId)
            ->get();

        return view('assistant.contents.groups_index', compact('groups'));
    }

    // Show contents of a group
    public function index(Group $group)
    {
        $contents = $group->contents()
            ->with('uploadedBy.user')
            ->latest()
            ->get();

        return view('assistant.contents.index', compact('group', 'contents'));
    }

    // Create content form
    public function create(Group $group)
    {
        $types = ContentTypeEnum::cases();
        return view('assistant.contents.create', compact('group', 'types'));
    }

    // Store new content
    public function store(Request $request, Group $group)
    {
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
            'uploaded_by' => Auth::user()->assistant->id,
        ]);

        // Notify students about new content
        $students = $group->studentUsers()->filter(); // make sure no null
        $this->notificationService->send(
            $students,
            NotificationTypeEnum::content,
            'New Content Available',
            "A new {$content->type} has been added: {$content->title}",
            $content
        );

        //  Notify students about deadline (if any)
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

    // Show single content
    public function show(Group $group, Content $content)
    {
        return view('assistant.contents.show', compact('group', 'content'));
    }

    // Edit content form
    public function edit(Group $group, Content $content)
    {
        $types = ContentTypeEnum::cases();
        return view('assistant.contents.edit', compact('group', 'content', 'types'));
    }

    // Update content
    public function update(Request $request, Group $group, Content $content)
    {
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

        //  Notify students if deadline changed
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

    // Delete content
    public function destroy(Group $group, Content $content)
    {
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
}
