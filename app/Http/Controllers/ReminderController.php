<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = Auth::user()->reminders()->with('medication')->get();
        return view('pages.reminders.index', compact('reminders'));
    }

    public function create()
    {
        $medications = Auth::user()->medications()
            ->where('end_date', '>=', now())
            ->get();
        return view('pages.reminders.create', compact('medications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medication_id' => 'required|exists:medications,id',
            'reminder_time' => 'required|date_format:H:i',
            'frequency'     => 'required|string',
            'notes'         => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['active']  = true;

        Reminder::create($validated);

        return redirect()->route('reminders.index')
            ->with('success', 'Rappel créé avec succès !');
    }

    public function update(Request $request, Reminder $reminder)
    {
        // Vérifier que le rappel appartient à l'utilisateur connecté
        if ($reminder->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $validated = $request->validate([
            'active' => 'required|boolean',
        ]);

        $reminder->update($validated);

        return redirect()->route('reminders.index')
            ->with('success', 'Rappel mis à jour avec succès !');
    }
}