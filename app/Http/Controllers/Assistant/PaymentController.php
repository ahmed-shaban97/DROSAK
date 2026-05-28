<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\NotificationTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\NotificationService;
use App\Traits\HasTeacherContext;
use Illuminate\Http\Request;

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
        $teacherId = $this->getTeacherId();

        abort_unless(
            $payment->group->teacher_id == $teacherId,
            403
        );

        $payment->load([
            'student.user',
            'subscription.group',
            'group'
        ]);

        return view('assistant.payments.show', compact('payment'));
    }

    public function create(Subscription $subscription)
    {
        $teacherId = $this->getTeacherId();

        abort_unless(
            $subscription->group->teacher_id == $teacherId,
            403
        );

        return view('assistant.payments.create', compact('subscription'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount'          => 'required|numeric|max:999999',
            'payment_date'    => 'required|date',
            'notes'           => 'nullable|string|max:500',
            'receipt_path'    => 'nullable|string|max:1000',
        ]);

        $subscription = Subscription::with('group.teacher.assistants.user')->findOrFail($request->subscription_id);

        $teacherId = $this->getTeacherId();

        abort_unless(
            $subscription->group->teacher_id == $teacherId,
            403
        );

        $payment = Payment::create([
            'subscription_id' => $subscription->id,
            'student_id'      => $subscription->student_id,
            'group_id'        => $subscription->group_id,
            'amount'          => $request->amount,
            'payment_date'    => $request->payment_date,
            'status'          => PaymentStatusEnum::paid,
            'notes'           => $request->notes,
            'receipt_path'    => $request->receipt_path,
        ]);

        $teacher    = $subscription->group->teacher;
        $assistants = $teacher->assistants->map(fn($a) => $a->user)->filter();

        $paymentMessage = "A payment of {$payment->amount} EGP has been recorded for {$subscription->group->name}.";

        // إشعار للطالب
        $this->notificationService->send(
            $subscription->student->user,
            NotificationTypeEnum::payment,
            'Payment Received',
            $paymentMessage,
            $payment
        );

        // إشعار للمدرس
        $this->notificationService->send(
            $teacher->user,
            NotificationTypeEnum::payment,
            'New Payment Recorded',
            $paymentMessage,
            $payment
        );

        // إشعار للأسيستانتس
        $this->notificationService->send(
            $assistants,
            NotificationTypeEnum::payment,
            'New Payment Recorded',
            $paymentMessage,
            $payment
        );

        return redirect()
            ->route('assistant.payments.show', $payment)
            ->with('success', 'Payment has been recorded successfully.');
    }
}
