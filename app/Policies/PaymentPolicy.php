<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Payment;

class PaymentPolicy
{
    public function view(User $user, Payment $payment): bool
    {
        return $this->ownsPayment($user, $payment);
    }

    public function update(User $user, Payment $payment): bool
    {
        return $this->ownsPayment($user, $payment);
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $this->ownsPayment($user, $payment);
    }

    private function ownsPayment(User $user, Payment $payment): bool
    {
        // Teacher
        if ($user->teacher) {
            return $payment->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $payment->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
    public function refund(User $user, Payment $payment): bool
    {
        return $this->ownsPayment($user, $payment);
    }
}
