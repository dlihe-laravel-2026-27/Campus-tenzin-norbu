<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('club')->orderBy('starts_at')->paginate(9);

        return view('events.index', ['events' => $events]);
    }
}
