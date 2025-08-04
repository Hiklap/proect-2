<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $currentDate = date('Y-m-d');
        
        // Получаем 3 мероприятия текущего или следующего месяца
        $events = DB::table('events')
            ->whereRaw("MONTH(event_date) = MONTH(?) OR MONTH(event_date) = MONTH(DATE_ADD(?, INTERVAL 1 MONTH))", [$currentDate, $currentDate])
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        $news = DB::table('news')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('home', compact('events', 'news'));
    }
}

