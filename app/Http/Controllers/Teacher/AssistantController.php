<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use App\Models\Assistant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Enums\UserRoleEnum;
use Illuminate\Support\Facades\Hash;

class AssistantController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * Display a listing of the assistants.
     */
    public function index()
    {
        $this->authorize('viewAny', Assistant::class);

        $teacher = auth()->user()->teacher;

        $assistants = $teacher
            ->assistants()
            ->with('user')
            ->latest()
            ->paginate(5); // استخدم paginate بدل total عشان ما يبقاش فيه error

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
    public function store(Request $request)
    {
        $this->authorize('create', Assistant::class);

        $request->validate([
            'name'     => '|string|max:255',
            'email'    => '|email|unique:users,email',
            'phone'    => 'nullable|unique:users,phone',
            'password' => '|confirmed|min:6',
        ]);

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
            'teacher_id' => auth()->user()->teacher->id,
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
    public function update(Request $request, Assistant $assistant)
    {
        $this->authorize('update', $assistant);

        $request->validate([
            'name'  => '|string|max:255',
            'email' => '|email|unique:users,email,' . $assistant->user_id,
            'phone' => 'nullable|unique:users,phone,' . $assistant->user_id, // validate phone
        ]);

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
