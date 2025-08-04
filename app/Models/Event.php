<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'title',
        'description',
        'event_date',
    ];

    protected $dates = ['event_date'];
    protected $dateFormat = 'Y-m-d H:i:s';

   
    public static function getUpcomingEvents()
    {
        return self::whereMonth('event_date', now()->month)
            ->orWhereMonth('event_date', now()->addMonth()->month)
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();
    }
}
  