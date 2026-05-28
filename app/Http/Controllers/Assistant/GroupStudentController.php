<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use App\Models\Student;
use App\Enums\UserRoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Traits\HasTeacherContext;

class GroupStudentController extends Controller
{
    use HasTeacherContext;

    /**
     * Show create student form for a specific group
     */
    public function create(Group $group)
    {
        $this->authorizeGroup($group);

        return view('assistant.groups.students.create', compact('group'));
    }

    /**
     * Store new student and attach to group
     */
    public function store(Request $request, Group $group)
    {
        $this->authorizeGroup($group);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20|regex:/^[+0-9\s-]{8,20}$/|unique:users,phone',
            'password' => 'required|min:6',
        ]);

        DB::transaction(function () use ($request, $group) {

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role_id'  => UserRoleEnum::STUDENT->value,
            ]);

            $student = Student::create([
                'user_id' => $user->id,
            ]);

            $group->students()->attach($student->id);
        });

        return redirect()
            ->route('assistant.groups.show', $group->id)
            ->with('success', 'Student created and added to group successfully');
    }

    /**
     * Shared authorization helper
     */
    private function authorizeGroup(Group $group): void
    {
        if ($group->teacher_id !== $this->getTeacherId()) {
            abort(403);
        }
    }
}
