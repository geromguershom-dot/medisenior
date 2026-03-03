<?php
// app/Http/Controllers/ProfileController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        // Total des prises ce mois
        $totalTakes = $user->medicationTakes()
            ->whereMonth('taken_at', now()->month)
            ->count();

        // Prises marquées comme effectuées ce mois
        $takenCount = $user->medicationTakes()
            ->whereMonth('taken_at', now()->month)
            ->where('confirmed', true)
            ->count();

        // Calcul des jours consécutifs (streak)
        $streakDays = 0;
        $date = Carbon::today();
        while (true) {
            $hasTake = $user->medicationTakes()
                ->whereDate('taken_at', $date)
                ->where('confirmed', true)
                ->exists();
            if (!$hasTake) break;
            $streakDays++;
            $date->subDay();
        }

        return view('pages.profile.show', compact(
            'user',
            'totalTakes',
            'takenCount',
            'streakDays'
        ));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('pages.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'phone'             => 'nullable|string|max:20',
            'birthdate'         => 'nullable|date',
            'emergency_contact' => 'nullable|string|max:255',
            'medical_notes'     => 'nullable|string',
        ]);

        $user->update($request->only([
            'name', 'email', 'phone',
            'birthdate', 'emergency_contact', 'medical_notes'
        ]));

        return redirect()->route('profile.show')
            ->with('success', 'Votre profil a été mis à jour avec succès !');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'  => 'required',
            'password'          => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Votre mot de passe a été changé avec succès !');
    }
}