<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('club')->withcount('attendees')->orderBy('starts_at')->paginate(9);

        return view('events.index', ['events' => $events]);
    }

    // show , try to show sinle data. (blade file and controller method show, Route Model Binding)
    public function show(Event $event): View
    {
        $event->load('attendees');
        return view('events.show', [
            'event' => $event,
            'isRegistered' => $event->attendees()->where('user_id', $this->currentStudent()->id)->exists(),
        ]);

    } 

    public function create(): View
    {
        return view('events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $data = $request->validated(); // data validation

        $data['user_id'] = User::first()->id; // dummy user fetch and used it for the user_id field

        Event::create($data);  // Through Event Model it creates the data in database;

        return redirect()->route('events.index');  // redirect to index page
    }

    public function edit(Event $event): View
    {
        return view('events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event deleted successfully.');
        
    }
}