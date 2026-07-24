<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use App\Models\Student;
use App\Enums\UserRoleEnum;
use App\Http\Requests\StoreGroupStudentRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GroupStudentController extends Controller
{
    /**
     * Show create student form for a specific group
     */
    public function create(Group $group)
    {
        $this->authorize('view', $group);

        return view('assistant.groups.students.create', compact('group'));
    }


    /**
     * Store new student and attach to group
     */
    public function store(StoreGroupStudentRequest $request, Group $group)
    {
        $this->authorize('update', $group);
        DB::transaction(function () use ($request, $group) {

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role'     => UserRoleEnum::STUDENT->value,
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
}
