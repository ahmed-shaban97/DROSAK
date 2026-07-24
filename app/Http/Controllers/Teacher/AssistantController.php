<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use App\Models\Assistant;
use App\Http\Requests\StoreAssistantRequest;
use App\Http\Requests\UpdateAssistantRequest;
use App\Http\Controllers\Controller;
use App\Enums\UserRoleEnum;
use Illuminate\Support\Facades\Hash;
use App\Traits\HasTeacherContext;

class AssistantController extends Controller
{
    use HasTeacherContext;
    /**
     * Display a listing of the assistants.
     */
    public function index()
    {
        $this->authorize('viewAny', Assistant::class);

        $teacher = $this->getTeacher();

        $assistants = $teacher
            ->assistants()
            ->with('user')
            ->latest()
            ->paginate(5);

        return view('teacher.assistants.index', compact('assistants'));
    }

    /**
     * Show the form for creating a new assistant.
     */
    public function create()
    {
        $this->authorize('create', Assistant::class);

        return view('teacher.assistants.create');
    }

    /**
     * Store a newly created assistant in storage.
     */
    public function store(StoreAssistantRequest $request)
    {
        $this->authorize('create', Assistant::class);

        //  create user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => UserRoleEnum::ASSISTANT,
        ]);

        //  attach assistant to current teacher
        Assistant::create([
            'user_id'    => $user->id,
            'teacher_id' => $this->getTeacherId(),
        ]);

        return redirect()
            ->route('teacher.assistants.index')
            ->with('success', 'Assistant created successfully');
    }

    /**
     * Show the form for editing the specified assistant.
     */
    public function edit(Assistant $assistant)
    {
        $this->authorize('update', $assistant);

        $assistant->load('user');

        return view('teacher.assistants.edit', compact('assistant'));
    }

    /**
     * Update the specified assistant in storage.
     */
    public function update(UpdateAssistantRequest $request, Assistant $assistant)
    {
        $this->authorize('update', $assistant);

        $assistant->user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()
            ->route('teacher.assistants.index')
            ->with('success', 'Assistant updated successfully');
    }

    /**
     * Remove the specified assistant from storage.
     */
    public function destroy(Assistant $assistant)
    {
        $this->authorize('delete', $assistant);

        // deleting user will cascade delete assistant
        $assistant->user->delete();

        return redirect()
            ->route('teacher.assistants.index')
            ->with('success', 'Assistant deleted successfully');
    }
}
