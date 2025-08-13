<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Discount extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'discounts';

    protected $fillable = [
        'code',
        'amount',
        'is_active',
        'type',
        'used_by'
    ];

    // Check if discount is valid and applicable for type
    public function isApplicableTo($type)
    {
        return $this->type === $type && $this->is_active;
    }
}
