<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\SubscriptionStatusEnum;
use App\Enums\UserRoleEnum;

class CheckSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        if ($user->role !== UserRoleEnum::STUDENT) {
            return $next($request);
        }

        $student = $user->student;

        if (!$student) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your student account is incomplete. Please contact support.');
        }

        $hasActive = $student->subscriptions()
            ->where('status', SubscriptionStatusEnum::active)
            ->where('end_date', '>=', now()->startOfDay())
            ->exists();

        if (!$hasActive) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your subscription has expired. Please renew or contact the assistant.');
        }

        return $next($request);
    }
}
