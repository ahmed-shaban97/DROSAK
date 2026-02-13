<?php

namespace App\Http\Controllers\Student;

use App\Models\Group;
use App\Models\Content;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class ContentController extends Controller
{
public function show(Group $group, Content $content)
{
    $student = Auth::user()->student;

    abort_unless($student->groups->contains($group->id), 403);

    abort_unless($content->group_id === $group->id, 404);

    $submission = $student->assignmentSubmissions()
        ->where('content_id', $content->id)
        ->first();

    $content->load('group:id,name');

    return view('student.groups.contents.show', compact('content', 'student', 'submission'));
}
}
