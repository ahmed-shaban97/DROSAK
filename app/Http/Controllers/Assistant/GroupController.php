<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Group;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assistant = Auth::user()->assistant;

        $groups = Group::with('teacher.user', 'students')
            ->where('teacher_id', $assistant->teacher_id)
            ->paginate(15);

        return view('assistant.groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('assistant.groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'schedule.day' => 'nullable|string',
        'schedule.start_at' => 'nullable',
        'schedule.end_at' => 'nullable|after:schedule.start_at',
    ]);

    $assistant = Auth::user()->assistant;

    $group = $assistant->teacher->groups()->create([
        'name' => $request->name,
    ]);

    if ($request->filled('schedule.day') && $request->filled('schedule.start_at') && $request->filled('schedule.end_at')) {
        $group->schedules()->create([
            'day' => $request->schedule['day'],
            'start_at' => $request->schedule['start_at'],
            'end_at' => $request->schedule['end_at'],
        ]);
    }

    return redirect()->route('assistant.groups.index')
                    ->with('success', 'Group created successfully!');
}


    /**
     * Display the specified resource.
     */
public function show($id)
{
    $assistant = Auth::user()->assistant;

    $group = Group::with('students.user', 'schedules', 'teacher.user')
        ->where('teacher_id', $assistant->teacher_id)
        ->findOrFail($id);

    return view('assistant.groups.show', compact('group'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $assistant = Auth::user()->assistant;

        $group = Group::where('teacher_id', $assistant->teacher_id)
            ->findOrFail($id);

        return view('assistant.groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'schedule.day' => 'nullable|string',
        'schedule.start_at' => 'nullable',
        'schedule.end_at' => 'nullable|after:schedule.start_at',
    ]);

    $assistant = Auth::user()->assistant;
    $group = Group::where('teacher_id', $assistant->teacher_id)->findOrFail($id);

    $group->update([
        'name' => $request->name,
    ]);

    // Add new schedule if provided
    if ($request->filled('schedule.day') && $request->filled('schedule.start_at') && $request->filled('schedule.end_at')) {
        $group->schedules()->create([
            'day' => $request->schedule['day'],
            'start_at' => $request->schedule['start_at'],
            'end_at' => $request->schedule['end_at'],
        ]);
    }

    return redirect()
        ->route('assistant.groups.index', $group->id)
        ->with('success', 'Group updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $assistant = Auth::user()->assistant;

        $group = Group::where('teacher_id', $assistant->teacher_id)
            ->findOrFail($id);

        $group->delete();

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Group deleted successfully.');
    }
}