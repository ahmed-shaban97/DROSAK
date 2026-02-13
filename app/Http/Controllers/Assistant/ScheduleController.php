<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Group;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index(Group $group)
    {
        $schedules = $group->schedules;
        return view('assistant.groups.schedules.index', compact('group', 'schedules'));
    }

    public function create(Group $group)
    {
        $assistant = Auth::user()->assistant;
        $groups = Group::where('teacher_id', $assistant->teacher_id)->get();

        return view('assistant.groups.schedules.create', compact('group', 'groups'));
    }


    public function store(Request $request, Group $group)
    {
        $request->validate([
            'day' => 'required|string',
            'start_at' => 'required',
            'end_at' => 'required|after:start_at',
        ]);

        $group->schedules()->create([
            'day' => $request->day,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);

        return redirect()
            ->route('assistant.groups.index', $group->id)
            ->with('success', 'Schedule added successfully');
    }

    public function edit(Group $group, Schedule $schedule)
    {
        return view('assistant.groups.schedules.edit', compact('group', 'schedule'));
    }

    public function update(Request $request, Group $group, Schedule $schedule)
    {
        $request->validate([
            'day' => 'required|string',
            'start_at' => 'required',
            'end_at' => 'required|after:start_at',
        ]);

        $schedule->update([
            'day' => $request->day,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);

        return redirect()
            ->route('assistant.groups.schedules.index', $group->id)
            ->with('success', 'Schedule updated successfully');
    }

public function destroy(Group $group, Schedule $schedule)
{
    $schedule->delete();

    return redirect()->back()
        ->with('success', 'Schedule deleted successfully');
}

public function allSchedules()
{
    $assistant = Auth::user()->assistant;

    $weekOrder = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

    $schedules = Schedule::with('group')
        ->whereHas('group', function ($q) use ($assistant) {
            $q->where('teacher_id', $assistant->teacher_id);
        })
        ->get()
        ->sortBy(function ($schedule) use ($weekOrder) {
            return array_search($schedule->day, $weekOrder);
        });

    return view('assistant.groups.schedules.all', compact('schedules'));
}


public function todaysSchedules()
{
    $assistant = Auth::user()->assistant;

    $today = Carbon::now()->format('l');

    $groups = Group::with(['schedules' => function($q) use ($today) {
        $q->where('day', $today);
    }])
    ->where('teacher_id', $assistant->teacher_id)
    ->get()
    ->filter(function($group) {
        return $group->schedules->count() > 0;
    });

    return view('assistant.groups.schedules.today', compact('groups', 'today'));
}

}
