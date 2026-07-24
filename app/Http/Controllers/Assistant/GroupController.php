<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Traits\HasTeacherContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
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
        $teacherName = $this->getTeacher()->user->name;
        return view('assistant.groups.create', compact('teacherName'));
    }

    public function store(StoreGroupRequest $request)
    {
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

    public function show(Group $group)
    {
        $this->authorize('view', $group);

        $group->load(
            'students.user',
            'schedules',
            'teacher.user:id,name'
        );

        return view('assistant.groups.show', compact('group'));
    }

    public function edit(Group $group)
    {
        $this->authorize('update', $group);

        $group->load([
            'teacher.user:id,name',
            'schedules'
        ]);

        return view('assistant.groups.edit', compact('group'));
    }

    public function update(UpdateGroupRequest $request, Group $group)
    {
        $this->authorize('update', $group);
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

    public function destroy(Group $group)
    {
        $this->authorize('delete', $group);

        $group->delete();

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Group deleted successfully.');
    }
}