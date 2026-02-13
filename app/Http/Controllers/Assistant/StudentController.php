<?php

namespace App\Http\Controllers\Assistant;

use App\Models\User;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Payment;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\NotificationService;

class StudentController extends Controller
{
    public function index()
    {
        $assistant = Auth::user()->assistant;

        if (!$assistant || !$assistant->teacher_id) {
            abort(403, 'You are not linked to any teacher.');
        }

        $teacherId = $assistant->teacher_id;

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
        $assistant = Auth::user()->assistant;

        $groups = Group::where('teacher_id', $assistant->teacher_id)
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
        'password' => 'required|min:6|confirmed',
        'groups'   => 'required|array|min:1',
        'groups.*' => 'exists:groups,id',
    ]);

    $assistant = Auth::user()->assistant;
    if (!$assistant || !$assistant->teacher_id) {
        abort(403);
    }

    $validGroupIds = Group::where('teacher_id', $assistant->teacher_id)
        ->whereIn('id', $request->groups)
        ->pluck('id')
        ->toArray();

    if (empty($validGroupIds)) {
        return back()->withErrors(['groups' => 'No valid groups selected.'])->withInput();
    }

    DB::transaction(function () use ($request, $validGroupIds) {

        // 🔥 User (حتى لو soft deleted)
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

        // 🔥 Student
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

        // 🔥 Attach بدون duplicate
        $student->groups()->syncWithoutDetaching($validGroupIds);
    });

    return redirect()
        ->route('assistant.students.index')
        ->with('success', 'Student assigned to groups successfully');
}


    public function show($id)
    {
        $assistant = Auth::user()->assistant;

        if (!$assistant || !$assistant->teacher_id) {
            abort(403);
        }

        $student = Student::with([
            'user',
            'parent.user',
            'groups' => function ($q) use ($assistant) {
                $q->where('teacher_id', $assistant->teacher_id)
                    ->select('groups.id', 'groups.name');
            }
        ])
            ->whereHas('groups', function ($q) use ($assistant) {
                $q->where('teacher_id', $assistant->teacher_id);
            })
            ->findOrFail($id);

        return view('assistant.students.show', compact('student'));
    }

    public function edit($id)
    {
        $assistant = Auth::user()->assistant;

        $student = Student::with('user', 'groups')->findOrFail($id);

        // التأكد إن الطالب ده في جروب من جروبات المدرس
        if (!$student->groups()->where('teacher_id', $assistant->teacher_id)->exists()) {
            abort(403, 'Student not found in your assigned groups.');
        }

        $groups = Group::where('teacher_id', $assistant->teacher_id)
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

        $assistant = Auth::user()->assistant;

        $student = Student::with('user')->findOrFail($id);

        // التأكد من صلاحية الطالب
        if (!$student->groups()->where('teacher_id', $assistant->teacher_id)->exists()) {
            abort(403);
        }

        $validGroupIds = Group::where('teacher_id', $assistant->teacher_id)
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
    $assistant = Auth::user()->assistant;

    $student = Student::with('groups')->findOrFail($id);

    $groupIds = $student->groups()
        ->where('teacher_id', $assistant->teacher_id)
        ->pluck('groups.id')
        ->toArray();

    if (empty($groupIds)) {
        return back()->withErrors(['error' => 'No groups found to detach from your teacher.']);
    }

    // 1. Detach الطالب من الجروبات
    $student->groups()->detach($groupIds);

    // 2. Soft Delete البيانات غير المالية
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

    // 3. Soft Delete الاشتراكات
    Subscription::where('student_id', $student->id)
        ->whereIn('group_id', $groupIds)
        ->delete();

    // 4. Payments ❌ لا تلمسها
    // لأنها سجل مالي دائم

    return back()->with(
        'success',
        'Student successfully removed from your groups. Financial records preserved.'
    );
}
    public function createParent()
    {
        $assistant = Auth::user()->assistant;
        $teacherId = $assistant->teacher_id;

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

        $assistant   = Auth::user()->assistant;
        $teacherId   = $assistant->teacher_id;

        $student = Student::whereHas('groups', fn($q) => $q->where('teacher_id', $teacherId))
            ->findOrFail($request->student_id);

        $notificationService = new NotificationService();

        DB::transaction(function () use ($request, $student, $notificationService) {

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

            $notificationService->send(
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
        $assistant = Auth::user()->assistant;

        $groups = Group::where('teacher_id', $assistant->teacher_id)->get();

        $students = Student::with('user')
            ->get()
            ->sortBy(function ($student) {
                return $student->user->name;
            });

        $teacherName = $assistant->teacher->user->name ?? 'No Teacher Assigned';

        return view('assistant.students.attach', compact('students', 'groups', 'teacherName'));
    }

public function attachStore(Request $request)
{
    $request->validate([
        'student_id'  => 'required|exists:students,id',
        'group_ids'   => 'required|array|min:1',
        'group_ids.*' => 'exists:groups,id',
    ]);

    $assistant = Auth::user()->assistant;
    $teacherId = $assistant->teacher_id;

    $student = Student::with('user')->findOrFail($request->student_id);

    $groups = Group::where('teacher_id', $teacherId)
        ->whereIn('id', $request->group_ids)
        ->get();

    foreach ($groups as $group) {
        // Restore Subscriptions
        Subscription::withTrashed()
            ->where('student_id', $student->id)
            ->where('group_id', $group->id)
            ->restore();

        // Restore Attendances
        Attendance::withTrashed()
            ->where('student_id', $student->id)
            ->where('group_id', $group->id)
            ->restore();

        // Restore Grades
        Grade::withTrashed()
            ->where('student_id', $student->id)
            ->where('group_id', $group->id)
            ->restore();

        // Restore Assignment Submissions
        AssignmentSubmission::withTrashed()
            ->where('student_id', $student->id)
            ->whereHas('content', function ($q) use ($group) {
                $q->where('group_id', $group->id);
            })
            ->restore();
    }

    $student->groups()->syncWithoutDetaching($groups->pluck('id'));

    // notification
    $notificationService = new NotificationService();
    $groupNames = $groups->pluck('name')->implode(', ');
    $notificationService->send(
        $student->user,
        NotificationTypeEnum::group_added,
        'Added to Group(s)',
        "You have been added to the following group(s): {$groupNames}",
        ['group_ids' => $groups->pluck('id')->toArray()]
    );

    return redirect()
        ->route('assistant.students.index')
        ->with('success', 'Student attached to selected groups successfully and old data restored.');
}

}
