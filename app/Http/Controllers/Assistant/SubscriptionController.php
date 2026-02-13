<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Subscription;
use App\Models\Student;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Enums\SubscriptionStatusEnum;
use App\Services\NotificationService;
use App\Enums\NotificationTypeEnum;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $assistant = Auth::user()->assistant;
        $teacher = $assistant->teacher;

        $groupIds = $teacher->groups()->pluck('id');

        $subscriptions = Subscription::with(['student.user', 'group'])
            ->whereIn('group_id', $groupIds)
            ->latest()
            ->paginate(20);

        return view('assistant.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $assistant = Auth::user()->assistant;
        $teacher = $assistant->teacher;

        $groups = $teacher->groups;

        $studentIds = $groups->flatMap(fn($g) => $g->students->pluck('id'))->unique();
        $students = Student::with('user')->whereIn('id', $studentIds)->get();

        return view('assistant.subscriptions.create', compact('students', 'groups'));
    }

public function store(Request $request)
{
    $assistant = Auth::user()->assistant;
    $teacher   = $assistant->teacher;

    $groupIds = $teacher->groups()->pluck('id')->toArray();

    $data = $request->validate([
        'student_id' => 'required|exists:students,id',
        'group_id'   => 'required|exists:groups,id',
        'price'      => 'required|numeric|min:0',
        'start_date' => 'required|date',
        'end_date'   => 'required|date|after:start_date',
    ]);

    if (!in_array($data['group_id'], $groupIds)) {
        return back()->withErrors([
            'group_id' => 'You cannot create a subscription for this group.'
        ])->withInput();
    }

    $group = Group::with('students:id')->findOrFail($data['group_id']);
    if (!$group->students->pluck('id')->contains($data['student_id'])) {
        return back()->withErrors([
            'student_id' => 'This student is not in the selected group.'
        ])->withInput();
    }

    $subscription = Subscription::withTrashed()
        ->where('student_id', $data['student_id'])
        ->where('group_id', $data['group_id'])
        ->first();

    if ($subscription) {
        // 🟢 Restore + Update
        $subscription->restore();
        $subscription->update([
            'price'      => $data['price'],
            'start_date' => $data['start_date'],
            'end_date'   => $data['end_date'],
            'status'     => SubscriptionStatusEnum::active,
        ]);
    } else {
        //  Create
        $subscription = Subscription::create([
            ...$data,
            'status' => SubscriptionStatusEnum::active,
        ]);
    }

    //  Notification
    $studentUser = optional($subscription->student)->user;
    if ($studentUser) {
        (new NotificationService())->send(
            $studentUser,
            NotificationTypeEnum::subscription,
            'Subscription Activated',
            "You have been subscribed to {$subscription->group->name} from {$subscription->start_date} to {$subscription->end_date}.",
            [
                'subscription_id' => $subscription->id,
                'group_id'        => $subscription->group_id,
            ]
        );
    }

    return redirect()
        ->route('assistant.subscriptions.index')
        ->with('success', 'Subscription saved successfully');
}



    public function edit(Subscription $subscription)
    {
        $assistant = Auth::user()->assistant;
        $teacher = $assistant->teacher;

        $groups = $teacher->groups;

        $studentIds = $groups->flatMap(fn($g) => $g->students->pluck('id'))->unique();
        $students = Student::with('user')->whereIn('id', $studentIds)->get();

        return view('assistant.subscriptions.edit', compact(
            'subscription', 'students', 'groups'
        ));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'price'      => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'status'     => 'required|in:0,1',
        ]);

        $subscription->update($data);

        // Send notification to student
        $studentUser = optional($subscription->student)->user;
        if ($studentUser) {
            $notificationService = new NotificationService();
            $notificationService->send(
                $studentUser,
                NotificationTypeEnum::subscription,
                'Subscription Updated',
                "Your subscription for {$subscription->group->name} has been updated. New period: {$subscription->start_date} to {$subscription->end_date}.",
                ['subscription_id' => $subscription->id, 'group_id' => $subscription->group_id]
            );
        }

        return redirect()
            ->route('assistant.subscriptions.index')
            ->with('success', 'Subscription updated successfully');
    }

    public function destroy(Subscription $subscription)
    {
        $studentUser = optional($subscription->student)->user;

        $subscription->delete();

        // Send notification to student
        if ($studentUser) {
            $notificationService = new NotificationService();
            $notificationService->send(
                $studentUser,
                NotificationTypeEnum::subscription,
                'Subscription Deleted',
                "Your subscription for {$subscription->group->name} has been cancelled.",
                ['subscription_id' => $subscription->id, 'group_id' => $subscription->group_id]
            );
        }

        return redirect()
            ->route('assistant.subscriptions.index')
            ->with('success', 'Subscription deleted successfully');
    }
}
