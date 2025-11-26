<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
    'user_id',
    'day_of_week',
    'time',
    'title',
    'description',
    ];

    protected $casts = [
    'time' => 'string',
    ];


    public function user()
    {
    return $this->belongsTo(User::class);
    }
}
