<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationController extends Controller
{
    public function index()
    {
        $medications = Auth::user()->medications()->get();
        return view('pages.medications.index', compact('medications'));
    }

    public function create()
    {
        return view('pages.medications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'dosage'      => 'required|string',
            'frequency'   => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
            'notes'       => 'nullable|string',
        ]);

        Auth::user()->medications()->create($validated);

        return redirect()->route('medications.index')
            ->with('success', 'Médicament ajouté avec succès !');
    }

    public function edit(Medication $medication)
    {
        if ($medication->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }
        return view('pages.medications.edit', compact('medication'));
    }

    public function update(Request $request, Medication $medication)
    {
        if ($medication->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'dosage'      => 'required|string',
            'frequency'   => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
            'notes'       => 'nullable|string',
        ]);

        $medication->update($validated);

        return redirect()->route('medications.index')
            ->with('success', 'Médicament mis à jour avec succès !');
    }

    public function destroy(Medication $medication)
    {
        if ($medication->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        $medication->delete();

        return redirect()->route('medications.index')
            ->with('success', 'Médicament supprimé avec succès !');
    }
}