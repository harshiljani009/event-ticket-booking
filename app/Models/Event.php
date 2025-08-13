<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['title', 'event_date', 'event_time', 'venue', 'category_id'];
    protected $table = 'events';

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function performers()
    {
        // return $this->belongsToMany(Performer::class)->withTimestamps()->withPivot('deleted_at')->using(EventPerformer::class);
        return $this->belongsToMany(Performer::class);
    }
}
