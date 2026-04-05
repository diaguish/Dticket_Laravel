<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ── ADMIN ──
        if ($user->role === 'admin') {
            $stats = [
                'projets'        => Project::count(),
                'tickets'        => Ticket::count(),
                'clients'        => User::where('role', 'client')->count(),
                'collaborateurs' => User::where('role', 'collaborateur')->count(),
            ];

            $derniers_tickets = Ticket::with('project', 'assignedTo')
                ->latest('created_at')->take(5)->get();

            $derniers_projets = Project::with('client')
                ->latest('created_at')->take(5)->get();

            return view('dashboard.admin', compact('stats', 'derniers_tickets', 'derniers_projets'));
        }

        // ── CLIENT / COMPANY ──
        if ($user->role === 'client') {
            $projets = Project::where('client_id', $user->id)
                ->withCount('tickets')
                ->latest('created_at')->get();

            $tickets = Ticket::whereIn('project_id', $projets->pluck('id'))
                ->with('project')->latest('created_at')->take(10)->get();

            return view('dashboard.client', compact('projets', 'tickets'));
        }

        // ── COLLABORATEUR / USER ──
        $tickets = Ticket::where('assigned_to_user_id', $user->id)
            ->with('project')
            ->latest('created_at')->get();

        $stats = [
            'total'    => $tickets->count(),
            'nouveau'  => $tickets->where('status', 'Nouveau')->count(),
            'en_cours' => $tickets->where('status', 'En cours')->count(),
            'en_test'  => $tickets->where('status', 'En test')->count(),
        ];

        return view('dashboard.collaborateur', compact('tickets', 'stats'));
    }
}