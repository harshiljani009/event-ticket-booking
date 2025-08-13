@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Checkout - {{ $product->name }}</h1>

    <p><strong>Quantity:</strong> {{ $quantity }}</p>
    @if($discount)
        <p><strong>Discount Applied:</strong> {{ $discount->code }} ({{ $discount->amount }})</p>
    @endif
    <p><strong>Total Amount:</strong> ${{ number_format(($product->price * $quantity) - ($discount->amount ?? 0), 2) }}</p>

    <form id="merchandise-payment-form">
        @csrf
        <div id="merch-card-element" class="border rounded px-3 py-2 mb-4"></div>
        <span id="merch-card-error" class="text-red-500 text-sm"></span>
        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Pay Now
        </button>
    </form>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe('{{ config('stripe.key') }}');
const elements = stripe.elements();
const card = elements.create('card');
card.mount('#merch-card-element');

const form = document.getElementById('merchandise-payment-form');
const clientSecret = "{{ $clientSecret }}";

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
        payment_method: {
            card: card,
            billing_details: {
                name: "{{ auth()->user()->name }}",
                email: "{{ auth()->user()->email }}"
            }
        }
    });

    if (error) {
        document.getElementById('merch-card-error').textContent = error.message;
    } else if (paymentIntent.status === 'succeeded') {
        window.location.href = "{{ route('store.checkout.success') }}";
    }
});
</script>
@endsection
