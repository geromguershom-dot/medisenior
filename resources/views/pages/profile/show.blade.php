{{-- resources/views/pages/profile/show.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Mon profil</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    input:focus, select:focus, textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,0.15); }
    .tab-active { border-bottom: 3px solid #0ea5e9; color: #0ea5e9; font-weight: 800; }
    .tab-inactive { border-bottom: 3px solid transparent; color: #9ca3af; }
    .avatar-ring { box-shadow: 0 0 0 4px white, 0 0 0 7px #0ea5e9; }
  </style>
</head>
<body class="flex min-h-screen">

  {{-- ===== SIDEBAR ===== --}}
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

    {{-- Utilisateur connecté --}}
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
      <a href="{{ route('takes.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">✅</span> Prises</a>
      <a href="{{ route('reminders.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">🔔</span> Rappels</a>
      <a href="{{ route('notifications.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">📬</span> Notifications</a>
      <a href="{{ route('profile.show') }}" class="flex items-center gap-4 px-4 py-3 bg-white/20 rounded-xl font-bold text-lg"><span class="text-2xl">👤</span> Mon profil</a>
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

  {{-- ===== MAIN ===== --}}
  <main class="ml-72 flex-1 p-8">
    <div class="max-w-3xl mx-auto">

      {{-- Message succès --}}
      @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
          <span class="text-2xl">✅</span> {{ session('success') }}
        </div>
      @endif

      {{-- Erreurs --}}
      @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-2xl mb-6">
          <strong class="flex items-center gap-2 mb-2"><span class="text-xl">⚠️</span> Erreurs :</strong>
          <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- ===== BANNIÈRE PROFIL ===== --}}
      <div class="card mb-8 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-sky-400 to-blue-500 relative">
          <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900&q=60"
            class="w-full h-full object-cover opacity-30" alt=""/>
        </div>
        <div class="px-8 pb-8 pt-0">
          <div class="flex items-end justify-between -mt-14 mb-4">
            {{-- Avatar initiale --}}
            <div class="w-24 h-24 rounded-full avatar-ring border-4 border-white bg-sky-500
              flex items-center justify-center text-white text-4xl font-bold">
              {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <a href="{{ route('profile.edit') }}"
              class="flex items-center gap-2 bg-sky-100 hover:bg-sky-200 text-sky-700 font-bold px-5 py-2.5 rounded-xl transition text-base">
              ✏️ Modifier le profil
            </a>
          </div>

          {{-- Nom et email --}}
          <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
          <p class="text-gray-500 text-lg mt-1">
            {{ $user->email }}
            @if($user->phone)
              · 📞 {{ $user->phone }}
            @endif
          </p>

          {{-- Badges --}}
          <div class="flex flex-wrap gap-3 mt-4">
            @if($user->birthdate)
              <span class="bg-sky-100 text-sky-700 px-3 py-1 rounded-full text-sm font-bold">
                📅 {{ \Carbon\Carbon::parse($user->birthdate)->age }} ans
              </span>
            @endif
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-bold">✅ Compte actif</span>
            <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-sm font-bold">
              💊 {{ $user->medications()->count() }} médicament(s)
            </span>
            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-bold">
              📅 Membre depuis {{ $user->created_at->format('d/m/Y') }}
            </span>
          </div>
        </div>
      </div>

      {{-- ===== STATS ===== --}}
      <div class="grid grid-cols-3 gap-5 mb-8">
        <div class="card p-5 text-center">
          <div class="text-4xl font-bold text-sky-600 mb-1">
            {{ $totalTakes > 0 ? round(($takenCount / $totalTakes) * 100) : 0 }}%
          </div>
          <div class="text-gray-500 font-semibold">Observance ce mois</div>
        </div>
        <div class="card p-5 text-center">
          <div class="text-4xl font-bold text-green-600 mb-1">{{ $totalTakes }}</div>
          <div class="text-gray-500 font-semibold">Prises enregistrées</div>
        </div>
        <div class="card p-5 text-center">
          <div class="text-4xl font-bold text-amber-600 mb-1">{{ $streakDays }}</div>
          <div class="text-gray-500 font-semibold">Jours consécutifs</div>
        </div>
      </div>

      {{-- ===== ONGLETS ===== --}}
      <div class="card mb-0 overflow-hidden">
        <div class="flex border-b border-gray-100 px-6">
          <button onclick="showTab('infos')" id="tab-infos" class="tab-active px-6 py-4 text-lg transition mr-2">
            👤 Informations
          </button>
          <button onclick="showTab('password')" id="tab-password" class="tab-inactive px-6 py-4 text-lg transition mr-2">
            🔒 Mot de passe
          </button>
        </div>

        {{-- TAB: Informations --}}
        <div id="panel-infos" class="p-8">
          <h2 class="text-2xl font-bold text-gray-700 mb-6">Mes informations personnelles</h2>
          <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Nom complet</label>
              <input type="text" name="name" value="{{ old('name', $user->name) }}"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
            </div>

            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Adresse e-mail</label>
              <input type="email" name="email" value="{{ old('email', $user->email) }}"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-gray-700 font-bold text-lg mb-2">Téléphone</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                  class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
              </div>
              <div>
                <label class="block text-gray-700 font-bold text-lg mb-2">Date de naissance</label>
                <input type="date" name="birthdate"
                  value="{{ old('birthdate', $user->birthdate ? \Carbon\Carbon::parse($user->birthdate)->format('Y-m-d') : '') }}"
                  class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
              </div>
            </div>

            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Contact d'urgence</label>
              <input type="text" name="emergency_contact"
                value="{{ old('emergency_contact', $user->emergency_contact) }}"
                placeholder="Nom et téléphone d'un proche"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
            </div>

            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Notes médicales</label>
              <textarea name="medical_notes" rows="3"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition resize-none"
                placeholder="Allergies, antécédents, médecin traitant...">{{ old('medical_notes', $user->medical_notes) }}</textarea>
            </div>

            <div class="flex justify-end">
              <button type="submit"
                class="bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl px-8 py-4 rounded-2xl shadow-lg transition">
                💾 Sauvegarder
              </button>
            </div>
          </form>
        </div>

        {{-- TAB: Mot de passe --}}
        <div id="panel-password" class="p-8 hidden">
          <h2 class="text-2xl font-bold text-gray-700 mb-6">Changer mon mot de passe</h2>
          <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-6 flex items-center gap-3">
            <span class="text-2xl">⚠️</span>
            <p class="text-amber-700 text-base">Choisissez un mot de passe difficile à deviner.</p>
          </div>
          <form action="{{ route('profile.change-password') }}" method="POST" class="space-y-5">
            @csrf
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Mot de passe actuel</label>
              <input type="password" name="current_password" placeholder="••••••••"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
              @error('current_password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Nouveau mot de passe</label>
              <input type="password" name="password" placeholder="Minimum 8 caractères"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
            </div>
            <div>
              <label class="block text-gray-700 font-bold text-lg mb-2">Confirmer le nouveau mot de passe</label>
              <input type="password" name="password_confirmation" placeholder="••••••••"
                class="w-full border-2 border-gray-200 rounded-2xl px-5 py-4 text-lg bg-gray-50 transition"/>
            </div>
            <div class="flex justify-end">
              <button type="submit"
                class="bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl px-8 py-4 rounded-2xl shadow-lg transition">
                🔒 Mettre à jour
              </button>
            </div>
          </form>
        </div>
      </div>

      {{-- Zone dangereuse --}}
      <div class="card p-6 mt-6 border border-red-100">
        <h3 class="text-xl font-bold text-red-600 mb-2">⚠️ Zone dangereuse</h3>
        <p class="text-gray-500 text-base mb-4">La suppression de votre compte est irréversible.</p>
        <button class="border-2 border-red-300 text-red-500 hover:bg-red-50 font-bold px-6 py-3 rounded-xl transition text-base">
          Supprimer mon compte
        </button>
      </div>

    </div>
  </main>

  <script>
    function showTab(tab) {
      ['infos','password'].forEach(t => {
        document.getElementById(`panel-${t}`).classList.add('hidden');
        document.getElementById(`tab-${t}`).className = 'tab-inactive px-6 py-4 text-lg transition mr-2';
      });
      document.getElementById(`panel-${tab}`).classList.remove('hidden');
      document.getElementById(`tab-${tab}`).className = 'tab-active px-6 py-4 text-lg transition mr-2';
    }

    {{-- Ouvrir le bon onglet si erreur de mot de passe --}}
    @if($errors->has('current_password') || $errors->has('password'))
      showTab('password');
    @endif
  </script>

</body>
</html>