<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(): View
    {
        return view('teams', [
            'teams' => Team::query()
                ->with('players')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'team_name' => ['required', 'string', 'max:255'],
        ]);

        if ($request->user()->team()->exists()) {
            return back()
                ->withErrors(['team_name' => 'Een coach kan slechts één team beheren.'])
                ->withInput();
        }

        $request->user()->team()->create([
            'name' => $validated['team_name'],
            'team_points' => 0,
        ]);

        return redirect()->route('teams.index');
    }
}
