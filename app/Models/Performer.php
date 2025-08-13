<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Performer extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name', 'image', 'bio'];
    protected $table = 'performers';

    public function events()
    {
        // return $this->belongsToMany(Event::class)->withTimestamps()->withPivot('deleted_at')->using(EventPerformer::class);
        return $this->belongsToMany(Event::class);
    }
}
