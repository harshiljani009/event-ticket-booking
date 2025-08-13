@extends('layouts.main')

@section('content')


<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Complete Payment - {{ $event->name }}</h1>

    <p class="mb-4">Quantity: {{ $quantity }}</p>
    <p class="mb-4">Total: ${{ number_format($amount, 2) }}</p>

    <!-- Stripe Card Element -->
    <form id="payment-form">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Discount Code:</label>
            <input type="text" name="discount_code" id="discount_code"
                class="w-full border rounded px-3 py-2" placeholder="Enter code if any">
        </div>

        <div id="card-element" class="mb-4 border p-2 rounded"></div>
        <button id="submit-button" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Pay ${{ number_format($amount, 2) }}
        </button>
        <p id="card-error" class="text-red-500 mt-2"></p>
    </form>
</div>
<!-- Stripe JS -->
<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe('{{ config('stripe.key') }}');
const elements = stripe.elements();
const card = elements.create('card');
card.mount('#card-element');

const form = document.getElementById('payment-form');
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
        document.getElementById('card-error').textContent = error.message;
    } else if (paymentIntent && paymentIntent.status === 'succeeded') {
        // Payment succeeded, redirect to success page
        window.location.href = "{{ route('payment.successful') }}" + 
        "?event_id={{ $event->id }}" +
        "&quantity={{ $quantity }}" +
        "&amount={{ $amount }}" +
        "&name=" + encodeURIComponent(document.querySelector('input[name="name"]').value) +
        "&email=" + encodeURIComponent(document.querySelector('input[name="email"]').value) +
        "&payment_intent=" + paymentIntent.id;
    }
});
</script>

@endsection
