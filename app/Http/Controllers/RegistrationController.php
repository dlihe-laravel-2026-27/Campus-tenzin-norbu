<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function store(Event $event): RedirectResponse
    {
        $student = $this->currentStudent();
        if ($event->attendees()->where('user_id', $student->id)->exists()) {
            // Handle case where student is already registered
            return back()->with('error', 'You are already registered for this event.');
        }

        if ($event->isFull()) {
            // Handle case where event is full
            return back()->with('error', 'This event is already full.');
        }

        $event->attendees()->attach($student->id);

        return back()->with('success', 'You have successfully registered for the event.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->attendees()->detach($this->currentStudent()->id);

        return back()->with('success', 'You have successfully unregistered from the event.');
    }

    public function index(Event $event)
    {
        $events = $this->currentStudent()
        ->registeredEvents()
        ->with('club')
        ->orderBy('starts_at')
        ->get();

        return view('registrations.index', [
            'events' => $events
        ]);
    }
}
