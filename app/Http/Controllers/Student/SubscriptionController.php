<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    protected function getStudent()
    {
        $user = Auth::user();

        if ($user->student) {
            return $user->student;
        }

        if ($user->parent) {

            $studentId = session('selected_student_id');

            $student = $user->parent
                ->students()
                ->find($studentId);

            if (!$student) {
                $student = $user->parent->students()->first();

                abort_if(!$student, 403);

                session([
                    'selected_student_id' => $student->id
                ]);
            }

            return $student;
        }

        abort(403);
    }

    public function index()
    {
        $student = $this->getStudent();

        $subscriptions = $student->subscriptions()
            ->with([
                'group:id,name',
                'payments' => function ($query) {
                    $query->latest('payment_date')
                        ->select(
                            'id',
                            'subscription_id',
                            'amount',
                            'payment_date',
                            'status',
                            'notes'
                        );
                },
                'refunds:id,subscription_id,amount,refund_date',

            ])
            ->latest('start_date')
            ->get();

        // Active count (based on end_date)
        $activeCount = $subscriptions->filter(function ($sub) {
            return $sub->end_date && $sub->end_date >= now();
        })->count();

        $preparedSubscriptions = $subscriptions->map(function ($subscription) {

            $grossPaid = $subscription->payments
                ->filter(fn($payment) => $payment->status === PaymentStatusEnum::paid)
                ->sum('amount');

            $refunded = $subscription->refunds->sum('amount');

            $totalPaid = $grossPaid - $refunded;

            $remaining = max($subscription->price - $totalPaid, 0);

            $daysLeft = $subscription->end_date
                ? floor(Carbon::now()->diffInDays($subscription->end_date, false))
                : 0;

            $isActive = $subscription->end_date && $subscription->end_date >= now();

            $progress = $subscription->price > 0
                ? min(100, ($totalPaid / $subscription->price) * 100)
                : 0;

            $borderColor = $daysLeft <= 0
                ? 'danger'
                : ($daysLeft <= 7 ? 'warning' : 'success');

            $badgeColor = $isActive ? 'success' : 'danger';

            return (object) [
                'id'           => $subscription->id,
                'group_name'   => $subscription->group?->name ?? 'Unknown Group',
                'start_date'   => $subscription->start_date->format('d M Y'),
                'end_date'     => $subscription->end_date->format('d M Y'),
                'price'        => $subscription->price,
                'total_paid'   => $totalPaid,
                'remaining'    => $remaining,
                'days_left'    => $daysLeft,
                'is_active'    => $isActive,
                'progress'     => $progress,
                'border_color' => $borderColor,
                'badge_color'  => $badgeColor,
                'payments'     => $subscription->payments,
                'refunded' => $refunded,
                'refunds'  => $subscription->refunds,
            ];
        });

        $totalPaid = $preparedSubscriptions->sum('total_paid');

        $pendingAmount = $preparedSubscriptions->sum('remaining');

        return view('student.subscriptions.index', compact(
            'preparedSubscriptions',
            'totalPaid',
            'pendingAmount',
            'activeCount'
        ));
    }
}
