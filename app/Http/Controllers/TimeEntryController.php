<?php

namespace App\Http\Controllers;

use App\Models\TimeEntry;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimeEntryController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'work_date' => 'required|date',
            'minutes'   => 'required|integer|min:1',
            'comment'   => 'nullable|string|max:500',
        ]);

        TimeEntry::create([
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
            'work_date' => $request->work_date,
            'minutes'   => $request->minutes,
            'comment'   => $request->comment,
        ]);

        return back()->with('success', 'Temps enregistré !');
    }

    public function destroy(TimeEntry $timeEntry)
    {
        $timeEntry->delete();
        return back()->with('success', 'Entrée supprimée.');
    }
}