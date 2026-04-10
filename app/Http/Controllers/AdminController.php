<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function clients()
    {
        $clients = User::where('role', 'client')
            ->withCount('projects')
            ->latest()->get();

        return view('admin.clients', compact('clients'));//['clients' => $clients]
    }

    public function collaborateurs()
    {
        $collaborateurs = User::where('role', 'collaborateur')
            ->withCount('assignedTickets')
            ->latest()->get();

        return view('admin.collaborateurs', compact('collaborateurs'));
    }
}