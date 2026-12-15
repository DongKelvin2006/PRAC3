<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::query()
            ->with('players')
            ->get();

        return view('teams', ['teams' => $teams]);
    }
}
