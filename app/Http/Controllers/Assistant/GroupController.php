<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Traits\HasTeacherContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    use HasTeacherContext;

    public function index()
    {
        $teacher = $this->getTeacher();

        $groups = $teacher->groups()
            ->with('students', 'teacher.user:id,name')
            ->paginate(10);

        return view('assistant.groups.index', compact('groups'));
    }

    public function create()
    {
        $assistant = Auth::user()->assistant;
$teacherName = $assistant?->teacher?->user?->name;
        return view('assistant.groups.create', compact('teacherName'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'schedule.day' => 'nullable|string',
            'schedule.start_at' => 'nullable',
            'schedule.end_at' => 'nullable|after:schedule.start_at',
        ]);

        $teacher = $this->getTeacher();

        $group = $teacher->groups()->create([
            'name' => $request->name,
        ]);

        if (
            $request->filled('schedule.day') &&
            $request->filled('schedule.start_at') &&
            $request->filled('schedule.end_at')
        ) {
            $group->schedules()->create([
                'day' => $request->schedule['day'],
                'start_at' => $request->schedule['start_at'],
                'end_at' => $request->schedule['end_at'],
            ]);
        }

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Group created successfully!');
    }

    public function show($id)
    {
        $teacherId = $this->getTeacherId();

        $group = Group::with('students.user', 'schedules', 'teacher.user')
            ->where('teacher_id', $teacherId)
            ->findOrFail($id);

        return view('assistant.groups.show', compact('group'));
    }

    public function edit(string $id)
    {
        $teacherId = $this->getTeacherId();

        $group = Group::with(['teacher.user:id,name', 'schedules'])
            ->where('teacher_id', $teacherId)
            ->findOrFail($id);

        return view('assistant.groups.edit', compact('group'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'schedule.day' => 'nullable|string',
            'schedule.start_at' => 'nullable',
            'schedule.end_at' => 'nullable|after:schedule.start_at',
        ]);

        $teacherId = $this->getTeacherId();

        $group = Group::where('teacher_id', $teacherId)
            ->findOrFail($id);

        $group->update([
            'name' => $request->name,
        ]);

        if (
            $request->filled('schedule.day') &&
            $request->filled('schedule.start_at') &&
            $request->filled('schedule.end_at')
        ) {
            $group->schedules()->create([
                'day' => $request->schedule['day'],
                'start_at' => $request->schedule['start_at'],
                'end_at' => $request->schedule['end_at'],
            ]);
        }

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Group updated successfully!');
    }

    public function destroy(string $id)
    {
        $teacherId = $this->getTeacherId();

        $group = Group::where('teacher_id', $teacherId)
            ->findOrFail($id);

        $group->delete();

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Group deleted successfully.');
    }
}
