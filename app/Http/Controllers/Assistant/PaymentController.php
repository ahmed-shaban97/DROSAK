<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Display a list of payments
    public function index()
    {
        $assistant = Auth::user()->assistant;

        $payments = $assistant->payments()
            ->with([
                'student.user:id,name',
                'subscription.group:id,name',
                'group:id,name'
            ])
            ->latest('payment_date')
            ->paginate(20);

        return view('assistant.payments.index', compact('payments'));
    }

    // Show details of a specific payment
    public function show(Payment $payment)
    {
        $assistant = Auth::user()->assistant;

        if (!$assistant->groups()->where('id', $payment->group_id)->exists()) {
            abort(403, 'This payment does not belong to your teacher groups.');
        }

        $payment->load([
            'student.user',
            'subscription.group',
            'group'
        ]);

        return view('assistant.payments.show', compact('payment'));
    }

    // Show the form to create a payment for a subscription
    public function create(Subscription $subscription)
    {
        $assistant = Auth::user()->assistant;

        if (!$assistant->groups()->where('id', $subscription->group_id)->exists()) {
            abort(403, 'This subscription does not belong to your teacher groups.');
        }

        return view('assistant.payments.create', compact('subscription'));
    }

    // Store a new payment
    public function store(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount'          => 'required|numeric|max:999999',
            'payment_date'    => 'required|date',
            'notes'           => 'nullable|string|max:500',
            'receipt_path'    => 'nullable|string|max:1000',
        ]);

        $subscription = Subscription::findOrFail($request->subscription_id);
        $assistant = Auth::user()->assistant;

        if (!$assistant->groups()->where('id', $subscription->group_id)->exists()) {
            abort(403, 'You are not allowed to add payments to this group.');
        }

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

        return redirect()
            ->route('assistant.payments.show', $payment)
            ->with('success', 'Payment has been recorded successfully.');
    }
}
