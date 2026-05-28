<?php

namespace App\Http\Controllers\Student;

use App\Models\Group;
use App\Models\Grade;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{

    public function index()
    {
        $student = Auth::user()->student;

        $groups = $student->groups()
            ->with(['teacher.user:id,name', 'schedules'])
            ->get();

        return view('student.groups.index', compact('groups'));
    }


    public function show(Group $group)
    {
        $student = Auth::user()->student;


        abort_unless($student->groups->contains($group->id), 403);

        $group->load([
            'teacher.user:id,name',
            'contents',
            'attendances' => function ($q) use ($student) {
                $q->where('student_id', $student->id)
                    ->latest('date');
            },
        ]);


        $grades = Grade::where('group_id', $group->id)
            ->where('student_id', $student->id)
            ->pluck('score', 'content_id');

        return view('student.groups.show', compact('group', 'grades'));
    }
}
