<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Discount;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Auth;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::with('images')->get();
        return view('store.index', compact('products'));
    }

    public function show(Product $product)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $product->load('images');
        return view('store.show', compact('product'));
    }

    public function checkoutProcess(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
            'size' => 'nullable|string',
            'discount_code' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity;
        $amount = $product->price * $quantity * 100; // Stripe expects cents

        // Apply discount if valid
        $discount = null;
        if ($request->discount_code) {
            $discount = Discount::where('code', $request->discount_code)
                                ->where('is_active', true)
                                ->where('type', 'merchandise')
                                ->first();

            if ($discount) {
                $amount -= $discount->amount * 100;
                if ($amount < 0) $amount = 0;
            }
        }

        // Create Stripe PaymentIntent
        Stripe::setApiKey(config('stripe.secret'));
        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'metadata' => [
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'quantity' => $quantity,
                'discount_code' => $discount?->code,
            ],
        ]);

        return view('store.checkout', [
            'product' => $product,
            'quantity' => $quantity,
            'discount' => $discount,
            'clientSecret' => $paymentIntent->client_secret
        ]);
    }

    public function checkoutSuccess(Request $request)
    {
        $productId = $request->query('product_id');
        $quantity = $request->query('quantity');
        $discountId = $request->query('discount_id');
        $amount = $request->query('amount');
        $paymentIntent = $request->query('payment_intent');

        $order = Order::create([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'quantity' => $quantity,
            'discount_id' => $discountId ?: null,
            'amount' => $amount * 100, // store in cents if consistent with Stripe
            'payment_status' => 'succeeded',
            'payment_method' => 'stripe',
            'stripe_payment_intent' => $paymentIntent
        ]);
        
        return view('store.success', compact('order'));
    }

}
