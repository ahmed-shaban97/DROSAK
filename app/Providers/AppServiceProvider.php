<?php

namespace App\Providers;

use App\Models\Attendance;
use App\Models\Content;
use App\Models\Grade;
use App\Models\Group;
use App\Models\ParentModel;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subscription;
use App\Policies\AttendancePolicy;
use App\Policies\ContentPolicy;
use App\Policies\GradePolicy;
use App\Policies\GroupPolicy;
use App\Policies\ParentPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\SchedulePolicy;
use App\Policies\StudentPolicy;
use App\Policies\SubscriptionPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
                Paginator::useBootstrapFive();
                Gate::policy(Group::class, GroupPolicy::class);
                Gate::policy(Content::class, ContentPolicy::class);
                Gate::policy(Attendance::class, AttendancePolicy::class);
                Gate::policy(Schedule::class, SchedulePolicy::class);
                Gate::policy(Grade::class, GradePolicy::class);
                Gate::policy(Payment::class, PaymentPolicy::class);
                Gate::policy(Subscription::class, SubscriptionPolicy::class);
                Gate::policy(Student::class, StudentPolicy::class);
                Gate::policy(ParentModel::class, ParentPolicy::class);

    }
}
