<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Order;
use App\Jobs\SendTicketEmail;
use Auth;

class CheckoutController extends Controller
{
    public function show($eventId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $event = Event::findOrFail($eventId); // Get event info
        return view('checkout.show', compact('event')); // Blade file for checkout page
    }

    public function store(Request $request)
    {
       $request->validate([
            'event_id' => 'required|exists:events,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        // Get event
        $event = Event::findOrFail($request->event_id);
        $quantity = $request->quantity;
        $amount = 100 * $quantity * 100; // Stripe expects amount in cents
        $discountCode = $request->discount_code ?? null;
        if($discountCode){
            $discount = \App\Models\Discount::where('code', $discountCode)
                        ->where('is_active', true)
                        ->first();
            if($discount){
                $amount -= $discount->amount * 100; // apply discount
                $discount->update(['used_by' => auth()->id(), 'is_active' => false]);
            }
        }

        // Create Stripe PaymentIntent
        \Stripe\Stripe::setApiKey(config('stripe.secret'));
        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'metadata' => [
                'event_id' => $event->id,
                'user_id' => auth()->id(),
                'quantity' => $quantity
            ],
        ]);

        // Pass data to payment page
        return view('checkout.payment', [
            'event' => $event,
            'quantity' => $quantity,
            'amount' => $amount,
            'clientSecret' => $paymentIntent->client_secret
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        // Get data from query parameters
        $eventId = $request->query('event_id');
        $quantity = $request->query('quantity');
        $amount = $request->query('amount');
        $paymentIntent = $request->query('payment_intent');

        $order = Order::create([
            'user_id' => auth()->id(),
            'event_id' => $eventId,
            'quantity' => $quantity,
            'amount' => $amount,
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'payment_status' => 'succeeded',
            'payment_method' => 'stripe',
            'stripe_payment_intent' => $paymentIntent
        ]);

        // send email
        if (!empty($order->customer_email)) {
            SendTicketEmail::dispatch($order);
        }

        return view('checkout.success', compact('order')); // Blade view for success page
    }
}
