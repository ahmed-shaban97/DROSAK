<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Subscription;

class SubscriptionPolicy
{
    public function view(User $user, Subscription $subscription): bool
    {
        return $this->ownsSubscription($user, $subscription);
    }

    public function update(User $user, Subscription $subscription): bool
    {
        return $this->ownsSubscription($user, $subscription);
    }

    public function delete(User $user, Subscription $subscription): bool
    {
        return $this->ownsSubscription($user, $subscription);
    }

    private function ownsSubscription(User $user, Subscription $subscription): bool
    {
        // Teacher
        if ($user->teacher) {
            return $subscription->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $subscription->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}
