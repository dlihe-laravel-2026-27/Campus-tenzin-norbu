<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClubRequest;
use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class ClubController extends Controller
{
    public function index()
    {
        $clubs = Club::orderBy('name')->paginate(9);

        return view('clubs.index', ['clubs' => $clubs]);
    }

    public function create()
    {
        return view('clubs.create');
        orderBy('name')->get();
    }

    public function store(ClubRequest $request)
    {
        $validated = $request->validated();

        $club = Club::create($validated);

        return redirect()
            ->route('clubs.show', $club->id)
            ->with('success', 'Club created successfully.');
    }

    public function show(Club $club)
    {
        return view('clubs.show', ['club' => $club]);
    }

    public function edit(Club $club)
    {
        return view('clubs.edit', ['club' => $club]);
    }

    public function update(ClubRequest $request, Club $club)
    {
        $validated = $request->validated();

        $club->update($validated);

        return redirect()
            ->route('clubs.show', $club->id)
            ->with('success', 'Club updated successfully.');
    }

    public function destroy(Club $club)
    {
        $club->delete();

        return redirect()
            ->route('clubs.index')
            ->with('success', 'Club deleted successfully.');
    }
}