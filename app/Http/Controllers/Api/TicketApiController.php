<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Project;

class TicketApiController extends Controller
{
    // GET /api/tickets
    public function index()
    {
        $tickets = Ticket::with('project', 'assignedTo', 'creator')
            ->latest()
            ->get()
            ->map(fn($t) => [
                'id'          => $t->id,
                'title'       => $t->title,
                'status'      => $t->status,
                'priority'    => $t->priority,
                'projet'      => $t->project->name ?? null,
                'assigne_a'   => $t->assignedTo->name ?? null,
                'cree_par'    => $t->creator->name ?? null,
                'created_at'  => $t->created_at->format('d/m/Y'),
            ]);

        return response()->json([
            'total'   => $tickets->count(),
            'tickets' => $tickets,
        ]);
    }

    // GET /api/tickets/{id}
    public function show(Ticket $ticket)
    {
        return response()->json([
            'id'                => $ticket->id,
            'title'             => $ticket->title,
            'description'       => $ticket->description,
            'status'            => $ticket->status,
            'priority'          => $ticket->priority,
            'billing_type'      => $ticket->billing_type,
            'estimated_minutes' => $ticket->estimated_minutes,
            'projet'            => $ticket->project->name ?? null,
            'assigne_a'         => $ticket->assignedTo->name ?? null,
            'temps_saisi'       => $ticket->timeEntries->sum('minutes'),
        ]);
    }

    // GET /api/projects/{id}/tickets
    public function byProject(Project $project)
    {
        $tickets = $project->tickets()
            ->with('assignedTo')
            ->get()
            ->map(fn($t) => [
                'id'        => $t->id,
                'title'     => $t->title,
                'status'    => $t->status,
                'priority'  => $t->priority,
                'assigne_a' => $t->assignedTo->name ?? null,
            ]);

        return response()->json([
            'projet'  => $project->name,
            'tickets' => $tickets,
        ]);
    }
}