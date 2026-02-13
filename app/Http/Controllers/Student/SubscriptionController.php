<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Enums\SubscriptionStatusEnum;

class SubscriptionController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;

        $subscriptions = $student->subscriptions()
            ->with([
                'group:id,name',
                'payments' => function ($query) {
                    $query->latest('payment_date')
                        ->select('id', 'subscription_id', 'amount', 'payment_date', 'status', 'notes')
                        ->take(6);
                }
            ])
            ->latest('start_date')
            ->get();

        $totalPaid = $student->payments()
            ->where('status', PaymentStatusEnum::paid->value)
            ->sum('amount');

        $pendingAmount = $student->subscriptions()
            ->where('status', SubscriptionStatusEnum::active->value)
            ->sum('price') - $totalPaid;

        $activeCount = $subscriptions->where('status', SubscriptionStatusEnum::active)->count();

        $preparedSubscriptions = $subscriptions->map(function ($subscription) {
            $totalPaid = $subscription->payments
                ->where('status', PaymentStatusEnum::paid->value)
                ->sum('amount');

            $remaining = max($subscription->price - $totalPaid, 0);

            $daysLeft = $subscription->end_date
                ? floor(Carbon::now()->diffInDays($subscription->end_date, false))
                : 0;

            $isActive = $subscription->status === SubscriptionStatusEnum::active;

            $progress = $subscription->price > 0
                ? min(100, ($totalPaid / $subscription->price) * 100)
                : 0;

            $borderColor = $daysLeft <= 0 ? 'danger' : ($daysLeft <= 7 ? 'warning' : 'success');
            $badgeColor  = $isActive ? 'success' : 'danger';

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
            ];
        });

        return view('student.subscriptions.index', compact(
            'preparedSubscriptions',
            'totalPaid',
            'pendingAmount',
            'activeCount'
        ));
    }
}
