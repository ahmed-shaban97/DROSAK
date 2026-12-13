<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\NotificationTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\NotificationService;
use App\Traits\HasTeacherContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

public function index()
{
        $teacherId = $this->getTeacherId();

        $payments = Payment::whereHas('group', function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })
            ->with([
                'student.user:id,name',
                'subscription.group:id,name',
                'group:id,name'
            ])
            ->latest('payment_date')
            ->paginate(20);

        return view('assistant.payments.index', compact('payments'));
    }


    public function show(Payment $payment)
    {
        $this->authorize('view', $payment);

$payment->load([
    'student.user',
    'subscription.group',
    'group',
    'refunds.recordedBy:id,name',
]);

        return view('assistant.payments.show', compact('payment'));
    }


    public function create(Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        return view('assistant.payments.create', compact('subscription'));
    }


public function store(StorePaymentRequest $request)
{
    $subscription = Subscription::with('group.teacher.assistants.user')
        ->findOrFail($request->subscription_id);

    $this->authorize('update', $subscription);

    $payment = DB::transaction(function () use ($subscription, $request) {
        // Lock the row so two simultaneous payments can't both pass the check below
        Subscription::whereKey($subscription->id)->lockForUpdate()->first();

$remaining = round((float) $subscription->price - $subscription->netPaid(), 2);
        if ((float) $request->amount > $remaining) {
            throw ValidationException::withMessages([
                'amount' => "Amount exceeds the remaining balance ({$remaining} EGP).",
            ]);
        }

        return Payment::create([
            'subscription_id' => $subscription->id,
            'student_id'      => $subscription->student_id,
            'group_id'        => $subscription->group_id,
            'amount'          => $request->amount,
            'payment_date'    => $request->payment_date,
            'status'          => PaymentStatusEnum::paid,
            'notes'           => $request->notes,
            'receipt_path'    => $request->receipt_path,
        ]);
    });

    // The payment is already saved: a notification failure must not break the request
    try {
        $this->notifyPayment($payment, $subscription);
    } catch (\Throwable $e) {
        report($e);
    }

    return redirect()
        ->route('assistant.payments.show', $payment)
        ->with('success', 'Payment has been recorded successfully.');
}

private function notifyPayment(Payment $payment, Subscription $subscription): void
{
    $teacher = $subscription->group->teacher;
    $assistants = $teacher->assistants->map(fn ($a) => $a->user)->filter();

    $paymentMessage =
        "A payment of {$payment->amount} EGP has been recorded for {$subscription->group->name}.";

    $this->notificationService->send(
        $subscription->student->user,
        NotificationTypeEnum::payment,
        'Payment Received',
        $paymentMessage,
        $payment
    );

    $parentUser = optional($subscription->student->parent)->user;

    if ($parentUser) {
        $this->notificationService->send(
            $parentUser,
            NotificationTypeEnum::payment,
            'Payment Received',
            "A payment of {$payment->amount} EGP has been recorded for {$subscription->student->user->name} in {$subscription->group->name}.",
            $payment
        );
    }

    $this->notificationService->send(
        $teacher->user,
        NotificationTypeEnum::payment,
        'New Payment Recorded',
        $paymentMessage,
        $payment
    );

    $this->notificationService->send(
        $assistants,
        NotificationTypeEnum::payment,
        'New Payment Recorded',
        $paymentMessage,
        $payment
    );
}
}
