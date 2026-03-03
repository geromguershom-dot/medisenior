{{-- resources/views/pages/medications/edit.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Modifier un médicament</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    input:focus, select:focus, textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,0.15); }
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
      <a href="{{ route('medications.index') }}" class="flex items-center gap-4 px-4 py-3 bg-white/20 rounded-xl font-bold text-lg"><span class="text-2xl">💊</span> Médicaments</a>
      <a href="{{ route('takes.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">✅</span> Prises</a>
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
        <a href="{{ route('medications.index') }}" class="hover:text-sky-600 transition">Mes médicaments</a>
        <span>›</span>
        <span class="text-gray-700 font-semibold">Modifier — {{ $medication->name }}</span>
      </div>

      <h1 class="text-4xl font-bold text-gray-800 mb-2">Modifier le médicament</h1>
      <p class="text-gray-500 text-xl mb-8">Mettez à jour les informations de votre traitement</p>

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
        <form action="{{ route('medications.update', $medication) }}" method="POST" class="space-y-6">
          @csrf
          @method('PUT')

          {{-- Nom --}}
          <div>
            <label class="block text-gray-700 font-bold text-lg mb-2">Nom du médicament *</label>
            <input type="text" name="name" value="{{ old('name', $medication->name) }}" required
              class="w-full border-2 {{ $errors->has('name') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} rounded-2xl px-5 py-4 text-lg transition"/>
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- Description --}}
          <div>
            <label class="block text-gray-700 font-bold text-lg mb-2">Description</label>
            <input type="text" name="description" value="{{ old('description', $medication->description) }}"
              class="w-full border-2 border-gray-200 bg-gray-50 rounded-2xl px-5 py-4 text-lg transition"/>
          </div>

          {{-- Dosage et Fréquence --}}
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Dosage *</label>
              <input type="text" name="dosage" value="{{ old('dosage', $medication->dosage) }}" required
                class="w-full border-2 {{ $errors->has('dosage') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} rounded-2xl px-5 py-4 text-lg transition"/>
              @error('dosage') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Fréquence *</label>
              <select name="frequency"
                class="w-full border-2 border-gray-200 bg-gray-50 rounded-2xl px-5 py-4 text-lg transition">
                <option value="1 fois par jour" {{ old('frequency', $medication->frequency) == '1 fois par jour' ? 'selected' : '' }}>1 fois par jour</option>
                <option value="2 fois par jour" {{ old('frequency', $medication->frequency) == '2 fois par jour' ? 'selected' : '' }}>2 fois par jour</option>
                <option value="3 fois par jour" {{ old('frequency', $medication->frequency) == '3 fois par jour' ? 'selected' : '' }}>3 fois par jour</option>
                <option value="1 fois par semaine" {{ old('frequency', $medication->frequency) == '1 fois par semaine' ? 'selected' : '' }}>1 fois par semaine</option>
                <option value="Selon besoin" {{ old('frequency', $medication->frequency) == 'Selon besoin' ? 'selected' : '' }}>Selon besoin</option>
              </select>
            </div>
          </div>

          {{-- Dates --}}
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Date de début *</label>
              <input type="date" name="start_date"
                value="{{ old('start_date', $medication->start_date ? \Carbon\Carbon::parse($medication->start_date)->format('Y-m-d') : '') }}"
                required
                class="w-full border-2 border-gray-200 bg-gray-50 rounded-2xl px-5 py-4 text-lg transition"/>
            </div>
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Date de fin</label>
              <input type="date" name="end_date"
                value="{{ old('end_date', $medication->end_date ? \Carbon\Carbon::parse($medication->end_date)->format('Y-m-d') : '') }}"
                class="w-full border-2 border-gray-200 bg-gray-50 rounded-2xl px-5 py-4 text-lg transition"/>
            </div>
          </div>

          {{-- Notes --}}
          <div>
            <label class="block text-gray-700 font-bold text-lg mb-2">Notes / Instructions</label>
            <textarea name="notes" rows="3"
              class="w-full border-2 border-gray-200 bg-gray-50 rounded-2xl px-5 py-4 text-lg transition resize-none">{{ old('notes', $medication->notes) }}</textarea>
          </div>

          {{-- Boutons --}}
          <div class="flex gap-4 pt-2">
            <a href="{{ route('medications.index') }}"
              class="flex-1 text-center px-6 py-4 border-2 border-gray-200 text-gray-600 font-bold text-xl rounded-2xl hover:bg-gray-50 transition">
              Annuler
            </a>
            <button type="submit"
              class="flex-1 bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl py-4 rounded-2xl shadow-lg transition">
              💾 Mettre à jour
            </button>
          </div>
        </form>
      </div>

      {{-- Supprimer --}}
      <div class="card p-6 mt-6 border border-red-100">
        <h3 class="text-xl font-bold text-red-600 mb-2">⚠️ Supprimer ce médicament</h3>
        <p class="text-gray-500 text-base mb-4">Cette action est irréversible.</p>
        <form action="{{ route('medications.destroy', $medication) }}" method="POST"
          onsubmit="return confirm('Supprimer {{ $medication->name }} définitivement ?')">
          @csrf
          @method('DELETE')
          <button class="border-2 border-red-300 text-red-500 hover:bg-red-50 font-bold px-6 py-3 rounded-xl transition text-base">
            🗑 Supprimer ce médicament
          </button>
        </form>
      </div>

    </div>
  </main>

</body>
</html>