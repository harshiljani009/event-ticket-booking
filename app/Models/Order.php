<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'orders';

    protected $fillable = [
        'user_id', 'event_id', 'product_id', 'quantity', 'amount', 'customer_name', 'customer_email',
        'payment_status', 'payment_method', 'stripe_payment_intent'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function event() {
        return $this->belongsTo(Event::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
