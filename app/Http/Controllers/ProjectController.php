<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 use App\Models\User;

class ProjectController extends Controller
{
    // Liste tous les projets
    public function index()
    {
        $projects = Project::with('client')->latest('created_at')->get();
        return view('projects.index', compact('projects'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        $clients =User::where('role', 'client')->orderBy('name')->get();
        return view('projects.create', compact('clients'));
    }

    // Sauvegarde un nouveau projet
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:actif,archive',
            'client_id' => 'required|exists:users,id',
        ]);

        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'client_id' => $request->client_id,
        ]);

        return redirect()->route('projects.index')->with('success', 'Projet créé avec succès !');
    }

    // Affiche un projet
    public function show(Project $project)
    {
        $project->load('tickets', 'client');
        return view('projects.show', compact('project'));
    }

    // Affiche le formulaire d'édition
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // Met à jour un projet
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:actif,archive',
        ]);

        $project->update($request->only('name', 'description', 'status'));

        return redirect()->route('projects.index')->with('success', 'Projet mis à jour !');
    }

    // Supprime un projet
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Projet supprimé !');
    }
}