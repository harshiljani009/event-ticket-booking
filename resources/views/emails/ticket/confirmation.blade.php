@component('mail::message')
# Ticket Confirmation

Hello {{ $order->customer_name }},

Thank you for your purchase! Here are your order details:

- **Event / Product:** {{ $order->event->name ?? $order->product->name }}
- **Quantity:** {{ $order->quantity }}
- **Total Paid:** ${{ number_format($order->amount / 100, 2) }}

@component('mail::button', ['url' => route('events.show', $order->event_id ?? 0)])
View Event
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
