<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\NotificationTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRefundRequest;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
class RefundController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function create(Payment $payment)
    {
        $this->authorize('refund', $payment);

        $payment->load('student.user', 'group', 'refunds');

        return view('assistant.refunds.create', compact('payment'));
    }

    public function store(StoreRefundRequest $request, Payment $payment)
    {
        $this->authorize('refund', $payment);

        $refund = DB::transaction(function () use ($request, $payment) {
            // Lock the payment row so two simultaneous refunds can't exceed it
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();

            $refundable = round(
                (float) $locked->amount - (float) $locked->refunds()->sum('amount'),
                2
            );

            if ((float) $request->amount > $refundable) {
                throw ValidationException::withMessages([
                    'amount' => "Amount exceeds what can still be refunded for this payment ({$refundable} EGP).",
                ]);
            }

            return Refund::create([
                'payment_id'      => $locked->id,
                'subscription_id' => $locked->subscription_id,
                'student_id'      => $locked->student_id,
                'group_id'        => $locked->group_id,
                'amount'          => $request->amount,
                'refund_date'     => $request->refund_date,
                'reason'          => $request->reason,
                'recorded_by'     => Auth::id(),
            ]);
        });

        // The refund is already saved: a notification failure must not break the request
        try {
            $this->notifyRefund($refund);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('assistant.payments.show', $payment)
            ->with('success', 'Refund has been recorded successfully.');
    }

    private function notifyRefund(Refund $refund): void
    {
        $refund->load('student.user', 'student.parent.user', 'group.teacher.user');

        $studentUser = $refund->student?->user;
        $groupName = $refund->group?->name;

        if (! $studentUser) {
            return;
        }

        $this->notificationService->send(
            $studentUser,
            NotificationTypeEnum::payment,
            'Refund Issued',
            "A refund of {$refund->amount} EGP has been issued for {$groupName}.",
            $refund
        );

        $parentUser = optional($refund->student->parent)->user;

        if ($parentUser) {
            $this->notificationService->send(
                $parentUser,
                NotificationTypeEnum::payment,
                'Refund Issued',
                "A refund of {$refund->amount} EGP has been issued for {$studentUser->name} in {$groupName}.",
                $refund
            );
        }
        $teacherUser = $refund->group?->teacher?->user;

        if ($teacherUser && $teacherUser->id !== Auth::id()) {
            $this->notificationService->send(
                $teacherUser,
                NotificationTypeEnum::payment,
                'Refund Recorded',
                Auth::user()->name . " recorded a refund of {$refund->amount} EGP for {$studentUser->name} in {$groupName}.",
                $refund
            );
        }
    }
}