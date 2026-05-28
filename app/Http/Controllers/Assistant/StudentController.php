<?php

namespace App\Http\Controllers\Assistant;

use App\Models\User;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Student;
use App\Models\Attendance;
use App\Enums\UserRoleEnum;
use App\Models\ParentModel;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Enums\NotificationTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Hash;
use App\Services\NotificationService;
use App\Traits\HasTeacherContext;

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

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'required|string|max:20|regex:/^[+0-9\s-]{8,20}$/',
            'password' => 'required|min:6',
            'groups'   => 'required|array|min:1',
            'groups.*' => 'exists:groups,id',
        ]);

        $teacherId = $this->getTeacherId();

        $validGroupIds = Group::where('teacher_id', $teacherId)
            ->whereIn('id', $request->groups)
            ->pluck('id')
            ->toArray();

        if (empty($validGroupIds)) {
            return back()->withErrors(['groups' => 'No valid groups selected.'])->withInput();
        }

        DB::transaction(function () use ($request, $validGroupIds) {

            $user = User::withTrashed()
                ->where('email', $request->email)
                ->first();

            if ($user) {
                $user->restore();
                $user->update([
                    'name'  => $request->name,
                    'phone' => $request->phone,
                ]);
            } else {
                $user = User::create([
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'phone'    => $request->phone,
                    'password' => Hash::make($request->password),
                    'role'     => UserRoleEnum::STUDENT->value,
                ]);
            }

            $student = Student::withTrashed()
                ->where('user_id', $user->id)
                ->first();

            if ($student) {
                $student->restore();
            } else {
                $student = Student::create([
                    'user_id' => $user->id,
                ]);
            }

            $student->groups()->syncWithoutDetaching($validGroupIds);
        });

        return redirect()
            ->route('assistant.students.index')
            ->with('success', 'Student assigned to groups successfully');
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
            ->whereHas('groups', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->findOrFail($id);

        return view('assistant.students.show', compact('student'));
    }

    public function edit($id)
    {
        $teacherId = $this->getTeacherId();

        $student = Student::with('user', 'groups')->findOrFail($id);

        if (!$student->groups()->where('teacher_id', $teacherId)->exists()) {
            abort(403);
        }

        $groups = Group::where('teacher_id', $teacherId)
            ->orderBy('name')
            ->get();

        return view('assistant.students.edit', compact('student', 'groups'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|string|max:20|regex:/^[+0-9\s-]{8,20}$/',
            'groups' => 'required|array|min:1',
            'groups.*' => 'exists:groups,id',
        ]);

        $teacherId = $this->getTeacherId();

        $student = Student::with('user')->findOrFail($id);

        if (!$student->groups()->where('teacher_id', $teacherId)->exists()) {
            abort(403);
        }

        $validGroupIds = Group::where('teacher_id', $teacherId)
            ->whereIn('id', $request->groups)
            ->pluck('id')
            ->toArray();

        if (empty($validGroupIds)) {
            return back()->withErrors(['groups' => 'No valid groups selected.'])->withInput();
        }

        $student->user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        $student->groups()->sync($validGroupIds);

        return redirect()->route('assistant.students.index')
            ->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $teacherId = $this->getTeacherId();

        $student = Student::with('groups')->findOrFail($id);

        $groupIds = $student->groups()
            ->where('teacher_id', $teacherId)
            ->pluck('groups.id')
            ->toArray();

        if (empty($groupIds)) {
            return back()->withErrors(['error' => 'No groups found to detach from your teacher.']);
        }

        $student->groups()->detach($groupIds);

        Attendance::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->delete();

        Grade::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->delete();

        AssignmentSubmission::where('student_id', $student->id)
            ->whereHas('content', function ($query) use ($groupIds) {
                $query->whereIn('group_id', $groupIds);
            })
            ->delete();

        Subscription::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->delete();

        return back()->with('success', 'Student successfully removed from your groups.');
    }

    public function createParent()
    {
        $teacherId = $this->getTeacherId();

        $students = Student::whereHas('groups', function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })
            ->whereNull('parent_id')
            ->with('user')
            ->get();

        return view('assistant.parents.create', compact('students'));
    }

    public function storeParent(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'phone'      => 'required|string|max:20|regex:/^[+0-9\s-]{8,20}$/|unique:users,phone',
            'password'   => 'required|min:6',
            'student_id' => 'required|exists:students,id',
        ]);

        $teacherId = $this->getTeacherId();

        $student = Student::whereHas('groups', fn($q) =>
            $q->where('teacher_id', $teacherId)
        )->findOrFail($request->student_id);

        DB::transaction(function () use ($request, $student) {

            $parentUser = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role'     => UserRoleEnum::PARENT->value,
            ]);

            $parent = ParentModel::create([
                'user_id' => $parentUser->id,
            ]);

            $student->parent()->associate($parent);
            $student->save();

            $this->notificationService->send(
                $student->user,
                NotificationTypeEnum::parent_linked,
                'Parent Account Linked',
                "A parent account ({$parentUser->name}) has been linked to your profile.",
                ['parent_id' => $parent->id, 'student_id' => $student->id]
            );
        });

        return redirect()->route('assistant.students.index')
            ->with('success', 'Parent account created and linked successfully');
    }

    public function destroyParent($id)
    {
        $parent = ParentModel::with('user', 'students')->findOrFail($id);

        foreach ($parent->students as $student) {
            $student->parent()->dissociate();
            $student->save();
        }

        $parent->user()->delete();
        $parent->delete();

        return redirect()->back()->with('success', 'Parent account deleted successfully');
    }

    public function attachForm()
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

    public function attachStore(Request $request)
    {
        $request->validate([
            'student_id'  => 'required|exists:students,id',
            'group_ids'   => 'required|array|min:1',
            'group_ids.*' => 'exists:groups,id',
        ]);

        $teacherId = $this->getTeacherId();

        $student = Student::with('user')->findOrFail($request->student_id);

        $groups = Group::where('teacher_id', $teacherId)
            ->whereIn('id', $request->group_ids)
            ->get();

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
                ->whereHas('content', fn($q) =>
                    $q->where('group_id', $group->id)
                )
                ->restore();
        }

        $student->groups()->syncWithoutDetaching($groups->pluck('id'));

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
}