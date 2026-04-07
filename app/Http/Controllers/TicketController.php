<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // Liste tous les tickets
    public function index()
    {
        $tickets = Ticket::with('project', 'assignedTo', 'creator')->latest('created_at')->get();
        return view('tickets.index', compact('tickets'));
    }

    // Formulaire de création
    public function create()
    {
        $projects = Project::where('status', 'actif')->get();
        $users = User::where('role', 'collaborateur')->get();
        $selectedProjectId = request('project_id');
        return view('tickets.create', compact('projects', 'users', 'selectedProjectId'));
    }

    // Sauvegarde
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Nouveau,Assigné,En cours,En test',
            'priority' => 'required|in:Low,Medium,Urgent',
            'billing_type' => 'required|in:Inclus,Facturable',
            'estimated_minutes' => 'nullable|integer|min:0',
            'project_id' => 'required|exists:projects,id',
            'assigned_to_user_id' => 'nullable|exists:users,id',
        ]);

        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'billing_type' => $request->billing_type,
            'estimated_minutes' => $request->estimated_minutes,
            'project_id' => $request->project_id,
            'assigned_to_user_id' => $request->assigned_to_user_id,
            'created_by_user_id' => Auth::id(),
        ]);

        if ($request->has('from_project')) {
            return redirect()->route('projects.show', $ticket->project_id)->with('success', 'Ticket créé !');
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket créé avec succès !');
    }
    // Détail d'un ticket
    public function show(Ticket $ticket)
    {
        $ticket->load('project', 'assignedTo', 'creator', 'timeEntries.user');
        return view('tickets.show', compact('ticket'));
    }

    // Formulaire d'édition
    public function edit(Ticket $ticket)
    {
        $projects = Project::where('status', 'actif')->get();
        $users = User::all();
        return view('tickets.edit', compact('ticket', 'projects', 'users'));
    }

    public function changerStatut(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:Nouveau,Assigné,En cours,En test',
        ]);

        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour !');
    }

    // Mise à jour
    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Nouveau,Assigné,En cours,En test',
            'priority' => 'required|in:Low,Medium,Urgent',
            'billing_type' => 'required|in:Inclus,Facturable',
            'estimated_minutes' => 'nullable|integer|min:0',
            'project_id' => 'required|exists:projects,id',
            'assigned_to_user_id' => 'nullable|exists:users,id',
        ]);

        $ticket->update($request->only(
            'title',
            'description',
            'status',
            'priority',
            'billing_type',
            'estimated_minutes',
            'project_id',
            'assigned_to_user_id'
        ));

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket mis à jour !');
    }

    // Suppression
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket supprimé !');
    }
}