{{-- resources/views/pages/takes/create.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Enregistrer une prise</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    input:focus, select:focus, textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,0.15); }
    .med-option { transition: all 0.2s; cursor: pointer; }
    .med-option:hover { border-color: #38bdf8; background: #f0f9ff; }
    .med-option.selected { border-color: #0ea5e9; background: #e0f2fe; }
  </style>
</head>
<body class="flex min-h-screen">

  {{-- SIDEBAR --}}
  <aside class="sidebar w-72 min-h-screen fixed left-0 top-0 flex flex-col text-white z-40 shadow-2xl">
    <div class="p-6 border-b border-white/20">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sky-600 text-2xl shadow">💊</div>
        <div>
          <div class="text-xl font-bold" style="font-family:'Playfair Display',serif">MediSenior</div>
          <div class="text-sky-200 text-sm">Votre santé, notre priorité</div>
        </div>
      </div>
    </div>
    <div class="p-6 border-b border-white/20 flex items-center gap-4">
      <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
      </div>
      <div>
        <div class="font-bold text-lg">{{ auth()->user()->name }}</div>
        <div class="text-sky-200 text-sm">{{ auth()->user()->email }}</div>
      </div>
    </div>
    <nav class="flex-1 p-4 space-y-1">
      <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">🏠</span> Tableau de bord</a>
      <a href="{{ route('medications.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">💊</span> Médicaments</a>
      <a href="{{ route('takes.index') }}" class="flex items-center gap-4 px-4 py-3 bg-white/20 rounded-xl font-bold text-lg"><span class="text-2xl">✅</span> Prises</a>
      <a href="{{ route('reminders.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">🔔</span> Rappels</a>
      <a href="{{ route('notifications.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">📬</span> Notifications</a>
      <a href="{{ route('profile.show') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">👤</span> Mon profil</a>
    </nav>
    <div class="p-4 border-t border-white/20">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="w-full flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition text-left">
          <span class="text-2xl">🚪</span> Déconnexion
        </button>
      </form>
    </div>
  </aside>

  {{-- MAIN --}}
  <main class="ml-72 flex-1 p-8">
    <div class="max-w-2xl mx-auto">

      {{-- Breadcrumb --}}
      <div class="flex items-center gap-2 text-gray-400 text-base mb-6">
        <a href="{{ route('takes.index') }}" class="hover:text-sky-600 transition">Mes prises</a>
        <span>›</span>
        <span class="text-gray-700 font-semibold">Enregistrer une prise</span>
      </div>

      <h1 class="text-4xl font-bold text-gray-800 mb-2">Enregistrer une prise</h1>
      <p class="text-gray-500 text-xl mb-8">Indiquez quel médicament vous avez pris</p>

      {{-- Erreurs --}}
      @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-2xl mb-6">
          <strong class="flex items-center gap-2 mb-2"><span class="text-xl">⚠️</span> Corrigez les erreurs :</strong>
          <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="card p-8">
        <form action="{{ route('takes.store') }}" method="POST" class="space-y-6">
          @csrf

          {{-- Choix du médicament --}}
          <div>
            <label class="block text-gray-700 font-bold text-lg mb-3">Quel médicament avez-vous pris ? *</label>

            @if($medications->isEmpty())
              <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-center gap-4">
                <span class="text-3xl">⚠️</span>
                <div>
                  <div class="font-bold text-amber-700 text-lg">Aucun médicament actif</div>
                  <div class="text-amber-600 text-base">
                    <a href="{{ route('medications.create') }}" class="underline font-bold">Ajoutez d'abord un médicament</a>
                    avant d'enregistrer une prise.
                  </div>
                </div>
              </div>
            @else
              {{-- Sélection visuelle --}}
              <div class="grid grid-cols-1 gap-3 mb-3">
                @foreach($medications as $med)
                  <label class="med-option border-2 border-gray-200 rounded-2xl p-4 flex items-center gap-4 {{ old('medication_id') == $med->id ? 'selected' : '' }}">
                    <input type="radio" name="medication_id" value="{{ $med->id }}"
                      {{ old('medication_id') == $med->id ? 'checked' : '' }}
                      class="w-5 h-5 accent-sky-500 flex-shrink-0"
                      onchange="this.closest('.grid').querySelectorAll('.med-option').forEach(el => el.classList.remove('selected')); this.closest('.med-option').classList.add('selected')"
                    />
                    <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">💊</div>
                    <div class="flex-1">
                      <div class="font-bold text-lg text-gray-800">{{ $med->name }}</div>
                      <div class="text-gray-500 text-base">{{ $med->dosage }} · {{ $med->frequency }}</div>
                    </div>
                  </label>
                @endforeach
              </div>
              @error('medication_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
              @enderror
            @endif
          </div>

          {{-- Date et heure --}}
          <div>
            <label class="block text-gray-700 font-bold text-lg mb-2">Date et heure de la prise *</label>
            <input
              type="datetime-local"
              name="taken_at"
              value="{{ old('taken_at', now()->format('Y-m-d\TH:i')) }}"
              class="w-full border-2 {{ $errors->has('taken_at') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} rounded-2xl px-5 py-4 text-lg transition"
            />
            @error('taken_at') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- Notes --}}
          <div>
            <label class="block text-gray-700 font-bold text-lg mb-2">Notes (optionnel)</label>
            <textarea name="notes" rows="3"
              placeholder="Ex: Pris avec le repas, légère nausée..."
              class="w-full border-2 border-gray-200 bg-gray-50 rounded-2xl px-5 py-4 text-lg transition resize-none">{{ old('notes') }}</textarea>
          </div>

          {{-- Boutons --}}
          <div class="flex gap-4 pt-2">
            <a href="{{ route('takes.index') }}"
              class="flex-1 text-center px-6 py-4 border-2 border-gray-200 text-gray-600 font-bold text-xl rounded-2xl hover:bg-gray-50 transition">
              Annuler
            </a>
            <button type="submit" {{ $medications->isEmpty() ? 'disabled' : '' }}
              class="flex-1 bg-sky-500 hover:bg-sky-600 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold text-xl py-4 rounded-2xl shadow-lg transition">
              ✅ Enregistrer la prise
            </button>
          </div>
        </form>
      </div>

    </div>
  </main>

</body>
</html>