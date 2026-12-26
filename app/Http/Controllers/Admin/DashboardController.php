<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Roster;
use App\Models\RosterEntry;
use App\Models\Song;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $choir = config('services.roster.choir');
        $today = now(config('services.roster.timezone'));
        $nextMonth = $today->copy()->startOfMonth()->addMonth();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_songs'    => Song::count(),
                'general'   => Song::whereJsonContains('seasons', 'general')->count(),
                'active_members' => Member::where('active', true)->count(),
            ],
            'choir'      => $choir,
            'nextMonth'  => $nextMonth->toDateString(),
            'nextRoster' => Roster::whereDate('month', $nextMonth)->first(['id', 'status']),
            'upcoming'   => RosterEntry::query()
                ->join('rosters', 'rosters.id', '=', 'roster_entries.roster_id')
                ->where('rosters.status', 'published')
                ->where('roster_entries.date', '>=', $today->toDateString())
                ->where('roster_entries.choir', 'like', "%{$choir}%")
                ->orderBy('roster_entries.date')
                ->orderBy('roster_entries.time')
                ->orderByDesc('rosters.month') // si dos roles cubren el mismo día, gana el más reciente
                ->limit(10)
                ->get(['roster_entries.date', 'roster_entries.time', 'roster_entries.celebration'])
                ->unique(fn ($e) => $e->date->toDateString() . ' ' . $e->time)
                ->take(5)
                ->values(),
        ]);
    }
}