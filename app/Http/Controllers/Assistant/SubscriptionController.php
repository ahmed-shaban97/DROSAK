<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\NotificationTypeEnum;
use App\Enums\SubscriptionStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Models\Group;
use App\Models\Student;
use App\Models\Subscription;
use App\Services\NotificationService;
use App\Traits\HasTeacherContext;
use Illuminate\Http\Request;
class SubscriptionController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

public function index(Request $request)
{
    $teacherId = $this->getTeacherId();

    $groupIds = Group::where('teacher_id', $teacherId)->pluck('id');

    $base = Subscription::whereIn('group_id', $groupIds);

    $dueCount = (clone $base)->owing()->count();

$totalDue = (clone $base)
    ->selectRaw('COALESCE(SUM(GREATEST(subscriptions.price - ' . Subscription::netPaidSql() . ', 0)), 0) AS total')
    ->first()?->total ?? 0;

    $subscriptions = Subscription::with(['student.user', 'group'])
        ->withSum('payments', 'amount')
        ->withSum('refunds', 'amount')
        ->whereIn('group_id', $groupIds)
        ->when($request->boolean('due'), fn ($q) => $q->owing())
        ->latest()
        ->paginate(20)
        ->withQueryString();

    return view('assistant.subscriptions.index', compact('subscriptions', 'dueCount', 'totalDue'));
}


    public function create()
    {
        $teacherId = $this->getTeacherId();

        $groups = Group::where('teacher_id', $teacherId)
            ->with('students')
            ->get();

        $studentIds = $groups
            ->flatMap(fn($g) => $g->students->pluck('id'))
            ->unique();

        $students = Student::with('user')
            ->whereIn('id', $studentIds)
            ->get();

        return view('assistant.subscriptions.create', compact(
            'students',
            'groups'
        ));
    }


    public function store(StoreSubscriptionRequest $request)
    {

        $data = $request->validated();
        $group = Group::with('students:id')
            ->findOrFail($data['group_id']);
        $this->authorize('view', $group);

        if (!$group->students->pluck('id')->contains($data['student_id'])) {
            return back()
                ->withErrors([
                    'student_id' => 'This student is not in the selected group.'
                ])
                ->withInput();
        }


        $subscription = Subscription::withTrashed()
            ->where('student_id', $data['student_id'])
            ->where('group_id', $data['group_id'])
            ->first();


        if ($subscription) {

            $subscription->restore();

            $subscription->update([
                'price'      => $data['price'],
                'start_date' => $data['start_date'],
                'end_date'   => $data['end_date'],
                'status'     => SubscriptionStatusEnum::active,
            ]);
        } else {

            $subscription = Subscription::create([
                ...$data,
                'status' => SubscriptionStatusEnum::active,
            ]);
        }


        $studentUser = optional($subscription->student)->user;

        if ($studentUser) {
            $this->notificationService->send(
                $studentUser,
                NotificationTypeEnum::subscription,
                'Subscription Activated',
                "You have been subscribed to {$subscription->group->name} from {$subscription->start_date} to {$subscription->end_date}.",
                $subscription
            );
        }


        return redirect()
            ->route('assistant.subscriptions.index')
            ->with('success', 'Subscription saved successfully');
    }


    public function edit(Subscription $subscription)
    {
        $this->authorize('view', $subscription);


        $teacherId = $this->getTeacherId();


        $groups = Group::where('teacher_id', $teacherId)
            ->with('students')
            ->get();


        $studentIds = $groups
            ->flatMap(fn($g) => $g->students->pluck('id'))
            ->unique();


        $students = Student::with('user')
            ->whereIn('id', $studentIds)
            ->get();


        return view('assistant.subscriptions.edit', compact(
            'subscription',
            'students',
            'groups'
        ));
    }


    public function update(UpdateSubscriptionRequest $request, Subscription $subscription)
    {
        $this->authorize('update', $subscription);


        $data = $request->validated();
        $subscription->update($data);
        $studentUser = optional($subscription->student)->user;

        if ($studentUser) {
            $this->notificationService->send(
                $studentUser,
                NotificationTypeEnum::subscription,
                'Subscription Updated',
                "Your subscription for {$subscription->group->name} has been updated.",
                $subscription
            );
        }


        return redirect()
            ->route('assistant.subscriptions.index')
            ->with('success', 'Subscription updated successfully');
    }
    public function destroy(Subscription $subscription)
    {
        $this->authorize('delete', $subscription);
        $studentUser = optional($subscription->student)->user;
        $groupName = $subscription->group->name;
        $subscription->delete();

        if ($studentUser) {
            $this->notificationService->send(
                $studentUser,
                NotificationTypeEnum::subscription,
                'Subscription Cancelled',
                "Your subscription for {$groupName} has been cancelled.",
                null
            );
        }


        return redirect()
            ->route('assistant.subscriptions.index')
            ->with('success', 'Subscription deleted successfully');
    }
}
