<?php

namespace App\Http\Controllers\Assistant;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::latest()
            // Search
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                      ->orWhere('subject_type', 'like', "%{$search}%")
                      ->orWhereHasMorph('causer', [User::class], function ($sub) use ($search) {
                          $sub->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })

            // Date filtering – the important part you're missing
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $from = Carbon::parse($request->date_from)->startOfDay();
                $query->whereDate('created_at', '>=', $from);
            })

            ->when($request->filled('date_to'), function ($query) use ($request) {
                $to = Carbon::parse($request->date_to)->endOfDay();
                $query->whereDate('created_at', '<=', $to);
            })

            ->with('causer', 'subject')
            ->paginate(15);

        // Keep the query string for pagination
        $activities->appends($request->query());

        return view('assistant.activity-logs.index', compact('activities'));
    }
}
