<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    public static function getAllEvents()
    {
        return Event::all();
    }


    public static function getAllNews()
    {
        return News::all();
    }


    public static function createEvent(array $data)
    {
        return Event::create($data);
    }


    public static function createNews(array $data)
    {
        return News::create($data);
    }


    public static function deleteEvent($id)
    {
        Event::destroy($id);
    }

    public static function deleteNews($id)
    {
        News::destroy($id);
    }
}
