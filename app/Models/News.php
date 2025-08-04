<?php

// app/Models/News.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'publish_date',
    ];

    protected $dates = ['publish_date'];

    protected $dateFormat = 'Y-m-d H:i:s';
}
