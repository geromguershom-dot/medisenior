<?php

namespace App\Http\Controllers;

use App\Models\MedicationTake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationTakeController extends Controller
{
    public function index()
    {
        $takes = Auth::user()->medicationTakes()
            ->with('medication')
            ->orderBy('taken_at', 'desc')
            ->get();

        return view('pages.takes.index', compact('takes'));
    }

    public function create()
    {
        $medications = Auth::user()->medications()
            ->where('end_date', '>=', now())
            ->get();

        return view('pages.takes.create', compact('medications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medication_id' => 'required|exists:medications,id',
            'taken_at'      => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        $validated['user_id']   = Auth::id();
        $validated['confirmed'] = true;

        MedicationTake::create($validated);

        return redirect()->route('takes.index')
            ->with('success', 'Prise enregistrée avec succès !');
    }
}