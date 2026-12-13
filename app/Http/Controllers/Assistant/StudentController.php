<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\NotificationTypeEnum;
use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\AttachParentRequest;
use App\Http\Requests\AttachStudentToGroupRequest;
use App\Http\Requests\StoreParentRequest;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Group;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Subscription;
use App\Models\User;
use App\Services\NotificationService;
use App\Traits\HasTeacherContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $teacherId = $this->getTeacherId();

        $students = Student::query()
            ->whereHas('groups', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->with([
                'user:id,name,email,phone',
                'groups' => function ($q) use ($teacherId) {
                    $q->where('teacher_id', $teacherId)
                        ->select('groups.id', 'groups.name');
                }
            ])
            ->select('students.id', 'students.user_id')
            ->latest()
            ->paginate(15);

        return view('assistant.students.index', compact('students'));
    }

    public function create()
    {
        $teacherId = $this->getTeacherId();

        $groups = Group::where('teacher_id', $teacherId)
            ->orderBy('name')
            ->get();

        return view('assistant.students.create', compact('groups'));
    }
public function store(StoreStudentRequest $request)
{
    $teacherId = $this->getTeacherId();

    $validGroupIds = Group::where('teacher_id', $teacherId)
        ->whereIn('id', $request->groups)
        ->pluck('id')
        ->toArray();

    if (empty($validGroupIds)) {
        return back()
            ->withErrors(['groups' => 'No valid groups selected.'])
            ->withInput();
    }

    $existingUser = User::withTrashed()
        ->where('email', $request->email)
        ->first();

    if ($existingUser && $existingUser->role !== UserRoleEnum::STUDENT) {
        return back()
            ->withErrors(['email' => 'This email belongs to an account that cannot be added as a student.'])
            ->withInput();
    }
if (! $existingUser && User::withTrashed()->where('phone', $request->phone)->exists()) {
    return back()
        ->withErrors(['phone' => 'This phone number is already used by another account.'])
        ->withInput();
}
    DB::transaction(function () use ($request, $validGroupIds, $existingUser) {
        if ($existingUser) {
            $user = $existingUser;

            if ($user->trashed()) {
                $user->restore();
            }
        } else {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role'     => UserRoleEnum::STUDENT->value,
            ]);
        }

        $student = Student::withTrashed()->firstOrCreate(['user_id' => $user->id]);

        if ($student->trashed()) {
            $student->restore();
        }

        $student->groups()->syncWithoutDetaching($validGroupIds);
    });

    return redirect()
        ->route('assistant.students.index')
        ->with('success', $existingUser
            ? 'Existing student was added to the selected groups. Their current login details were kept.'
            : 'Student assigned to groups successfully');
}
    public function show($id)
    {
        $teacherId = $this->getTeacherId();

        $student = Student::with([
            'user',
            'parent.user',
            'groups' => function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId)
                    ->select('groups.id', 'groups.name');
            }
        ])
            ->findOrFail($id);
        $this->authorize('view', $student);
        return view('assistant.students.show', compact('student'));
    }
    public function edit($id)
    {
        $student = Student::with('user', 'groups')
            ->findOrFail($id);


        $this->authorize('update', $student);


        $teacherId = $this->getTeacherId();

        $groups = Group::where('teacher_id', $teacherId)
            ->orderBy('name')
            ->get();


        return view('assistant.students.edit', compact(
            'student',
            'groups'
        ));
    }


    public function update(UpdateStudentRequest $request, $id)
    {
        $student = Student::with('user')
            ->findOrFail($id);
        $this->authorize('update', $student);
        $teacherId = $this->getTeacherId();

        $validGroupIds = Group::where('teacher_id', $teacherId)
            ->whereIn('id', $request->groups)
            ->pluck('id')
            ->toArray();

        if (empty($validGroupIds)) {
            return back()
                ->withErrors(['groups' => 'No valid groups selected.'])
                ->withInput();
        }
if (User::withTrashed()
    ->where('phone', $request->phone)
    ->where('id', '!=', $student->user_id)
    ->exists()) {
    return back()
        ->withErrors(['phone' => 'This phone number is already used by another account.'])
        ->withInput();
}
        $student->user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        $removedIds = $student->groups()
            ->where('teacher_id', $teacherId)
            ->pluck('groups.id')
            ->diff($validGroupIds)
            ->values()
            ->all();

        DB::transaction(function () use ($student, $validGroupIds, $removedIds) {
            $student->groups()->syncWithoutDetaching($validGroupIds);
            $this->detachFromGroups($student, $removedIds);
        });
        return redirect()
            ->route('assistant.students.index')
            ->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $student = Student::with('groups')
            ->findOrFail($id);


        $this->authorize('delete', $student);


        $teacherId = $this->getTeacherId();


        $groupIds = $student->groups()
            ->where('teacher_id', $teacherId)
            ->pluck('groups.id')
            ->toArray();


        if (empty($groupIds)) {
            return back()
                ->withErrors([
                    'error' => 'No groups found to detach from your teacher.'
                ]);
        }


        DB::transaction(fn() => $this->detachFromGroups($student, $groupIds));

        return back()
            ->with('success', 'Student successfully removed from your groups.');
    }


    public function attachParentForm()
    {
        $teacherId = $this->getTeacherId();

 $parents = ParentModel::query()
    ->where(function ($query) use ($teacherId) {
        $query->whereDoesntHave('students')
            ->orWhereHas('students.groups', fn ($q) => $q->where('teacher_id', $teacherId));
    })
    ->join('users', 'users.id', '=', 'parents.user_id')
    ->with('user')
    ->orderBy('users.name')
    ->select('parents.*')
    ->get();

        $students = Student::query()
            ->doesntHave('parent')
            ->whereHas('groups', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })
            ->with('user')
            ->get();


        return view('assistant.students.attach-parent', compact(
            'parents',
            'students'
        ));
    }
    public function attachParentStore(AttachParentRequest $request)
    {
        $student = Student::findOrFail($request->student_id);
        $this->authorize('update', $student);
$parent = ParentModel::findOrFail($request->parent_id);
$this->authorize('view', $parent);

if ($student->parent_id) {
    return back()->withErrors([
        'student_id' => 'This student already has a parent.',
    ]);
}
        return redirect()
            ->route('assistant.students.index')
            ->with('success', 'Parent attached successfully.');
    }
public function destroyParent($id)
{
    $parent = ParentModel::with('user')->findOrFail($id);

    $this->authorize('delete', $parent);

    DB::transaction(function () use ($parent) {
        $parent->students()->update(['parent_id' => null]);
        $parent->user()->delete();
        $parent->delete();
    });

    return back()->with('success', 'Parent account deleted successfully');
}
public function createParent()
{
    $teacherId = $this->getTeacherId();

    $students = Student::query()
        ->doesntHave('parent')
        ->whereHas('groups', fn ($q) => $q->where('teacher_id', $teacherId))
        ->with('user:id,name')
        ->get()
        ->sortBy(fn ($s) => $s->user->name);

    return view('assistant.parents.create', compact('students'));
}

public function storeParent(StoreParentRequest $request)
{
    $student = Student::findOrFail($request->student_id);
    $this->authorize('update', $student);

    if ($student->parent_id) {
        return back()
            ->withErrors(['student_id' => 'This student already has a parent.'])
            ->withInput();
    }

    $trashedUser = User::onlyTrashed()
        ->where('email', $request->email)
        ->first();

    if ($trashedUser && $trashedUser->role !== UserRoleEnum::PARENT) {
        return back()
            ->withErrors(['email' => 'This email is already used by another account.'])
            ->withInput();
    }
$phoneTaken = User::withTrashed()
    ->where('phone', $request->phone)
    ->when($trashedUser, fn ($q) => $q->where('id', '!=', $trashedUser->id))
    ->exists();

if ($phoneTaken) {
    return back()
        ->withErrors(['phone' => 'This phone number is already used by another account.'])
        ->withInput();
}
    DB::transaction(function () use ($request, $student, $trashedUser) {
        if ($trashedUser) {
            $trashedUser->restore();
            $trashedUser->update([
                'name'     => $request->name,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
            ]);
            $user = $trashedUser;
        } else {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role'     => UserRoleEnum::PARENT->value,
            ]);
        }

        $parent = ParentModel::firstOrCreate(['user_id' => $user->id]);

        $student->update(['parent_id' => $parent->id]);
    });

    return redirect()
        ->route('assistant.students.index')
        ->with('success', 'Parent account created successfully.');
}    public function attachForm()
    {
        $teacherId = $this->getTeacherId();

        $groups = Group::where('teacher_id', $teacherId)->get();

        $students = Student::with('user')
            ->whereHas('groups', fn($q) => $q->where('teacher_id', $teacherId))
            ->get()
            ->sortBy(fn($s) => $s->user->name);

        $teacherName = $this->getTeacher()->user->name ?? 'No Teacher Assigned';

        return view('assistant.students.attach', compact('students', 'groups', 'teacherName'));
    }
    public function attachStore(AttachStudentToGroupRequest $request)
    {
        $teacherId = $this->getTeacherId();
        $student = Student::with('user')->findOrFail($request->student_id);
        $this->authorize('update', $student);
        $groups = Group::where('teacher_id', $teacherId)
            ->whereIn('id', $request->group_ids)
            ->get();

        if ($groups->isEmpty()) {
            return back()
                ->withErrors([
                    'group_ids' => 'No valid groups selected.'
                ])
                ->withInput();
        }

        foreach ($groups as $group) {

            Subscription::withTrashed()
                ->where('student_id', $student->id)
                ->where('group_id', $group->id)
                ->restore();

            Attendance::withTrashed()
                ->where('student_id', $student->id)
                ->where('group_id', $group->id)
                ->restore();

            Grade::withTrashed()
                ->where('student_id', $student->id)
                ->where('group_id', $group->id)
                ->restore();

            AssignmentSubmission::withTrashed()
                ->where('student_id', $student->id)
                ->whereHas('content', function ($query) use ($group) {
                    $query->where('group_id', $group->id);
                })
                ->restore();
        }

        $student->groups()->syncWithoutDetaching(
            $groups->pluck('id')->toArray()
        );
        $groupNames = $groups->pluck('name')->implode(', ');

        $this->notificationService->send(
            $student->user,
            NotificationTypeEnum::group_added,
            'Added to Group(s)',
            "You have been added to: {$groupNames}",
            ['group_ids' => $groups->pluck('id')->toArray()]
        );

        return redirect()
            ->route('assistant.students.index')
            ->with('success', 'Student attached successfully');
    }
    private function detachFromGroups(Student $student, array $groupIds): void
    {
        if (empty($groupIds)) {
            return;
        }

        $student->groups()->detach($groupIds);

        Attendance::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->delete();

        Grade::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->delete();

        AssignmentSubmission::where('student_id', $student->id)
            ->whereHas('content', fn($q) => $q->whereIn('group_id', $groupIds))
            ->delete();

        Subscription::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->delete();
    }
}
