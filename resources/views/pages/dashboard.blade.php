{{-- resources/views/pages/dashboard.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
  <main class="ml-72 flex-1 p-8">
    {{-- Message de succès (connexion / déconnexion) --}}
@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 text-lg flex items-center gap-3">
        <span class="text-2xl">✅</span> {{ session('success') }}
    </div>
@endif
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Tableau de bord</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    .pill-badge { animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.6} }
    .progress-bar { transition: width 1s ease; }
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
      <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 bg-white/20 rounded-xl font-bold text-lg">
        <span class="text-2xl">🏠</span> Tableau de bord
      </a>
      <a href="{{ route('medications.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition">
        <span class="text-2xl">💊</span> Médicaments
      </a>
      <a href="{{ route('takes.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition">
        <span class="text-2xl">✅</span> Prises
      </a>
      <a href="{{ route('reminders.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition">
        <span class="text-2xl">🔔</span> Rappels
      </a>
      <a href="{{ route('notifications.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition relative">
        <span class="text-2xl">📬</span> Notifications
        @if($unreadNotifications > 0)
          <span class="ml-auto bg-red-400 text-white text-sm font-bold w-6 h-6 rounded-full flex items-center justify-center pill-badge">
            {{ $unreadNotifications }}
          </span>
        @endif
      </a>
      <a href="{{ route('profile.show') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition">
        <span class="text-2xl">👤</span> Mon profil
      </a>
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

  {{-- ===== MAIN CONTENT ===== --}}
  <main class="ml-72 flex-1 p-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-4xl font-bold text-gray-800">
          Bonjour, {{ auth()->user()->name }} 👋
        </h1>
        <p class="text-gray-500 text-xl mt-1">
          {{ ucfirst(\Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY')) }} — Prenez soin de vous
        </p>
      </div>
      <div class="flex items-center gap-4">
        <a href="{{ route('notifications.index') }}" class="relative p-3 bg-white rounded-full shadow text-2xl hover:shadow-md transition">
          🔔
          @if($unreadNotifications > 0)
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
              {{ $unreadNotifications }}
            </span>
          @endif
        </a>
        <div class="w-11 h-11 rounded-full border-2 border-sky-300 shadow bg-sky-500 flex items-center justify-center text-white font-bold text-lg">
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
      </div>
    </div>

    {{-- Stats Cards --}}
    @php
      $totalMeds     = $medications->count();
      $totalTodayTakes = $todayTakes->count();
      $nextReminder  = null; // tu pourras relier ça aux reminders plus tard
    @endphp

    <div class="grid grid-cols-3 gap-6 mb-8">
      <div class="card p-6 flex items-center gap-5">
        <div class="w-16 h-16 bg-sky-100 rounded-2xl flex items-center justify-center text-4xl">💊</div>
        <div>
          <div class="text-gray-500 font-semibold text-base">Médicaments actifs</div>
          <div class="text-4xl font-bold text-sky-600">{{ $totalMeds }}</div>
        </div>
      </div>
      <div class="card p-6 flex items-center gap-5">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-4xl">✅</div>
        <div>
          <div class="text-gray-500 font-semibold text-base">Prises aujourd'hui</div>
          <div class="text-4xl font-bold text-green-600">{{ $totalTodayTakes }}</div>
        </div>
      </div>
      <div class="card p-6 flex items-center gap-5">
        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center text-4xl">🔔</div>
        <div>
          <div class="text-gray-500 font-semibold text-base">Notifications</div>
          <div class="text-4xl font-bold text-amber-600">{{ $unreadNotifications }}</div>
        </div>
      </div>
    </div>

    {{-- Progress du jour --}}
    @php
      $progress = $totalMeds > 0 ? round(($totalTodayTakes / $totalMeds) * 100) : 0;
    @endphp
    <div class="card p-6 mb-8">
      <div class="flex justify-between items-center mb-3">
        <h2 class="text-2xl font-bold text-gray-700">Progression du jour</h2>
        <span class="text-sky-600 font-bold text-lg">{{ $progress }}%</span>
      </div>
      <div class="w-full bg-gray-100 rounded-full h-5">
        <div class="bg-gradient-to-r from-sky-400 to-green-400 h-5 rounded-full progress-bar" style="width:{{ $progress }}%"></div>
      </div>
      <p class="text-gray-500 mt-2 text-base">
        {{ $totalTodayTakes }} prise(s) enregistrée(s) sur {{ $totalMeds }} médicament(s) actif(s) aujourd'hui
        @if($progress >= 100) 🎉 @endif
      </p>
    </div>

    {{-- Médicaments + bannière --}}
    <div class="grid md:grid-cols-2 gap-8">

      {{-- Médicaments actifs --}}
      <div class="card p-6">
        <h2 class="text-2xl font-bold text-gray-700 mb-5">Médicaments actifs</h2>
        @forelse($medications as $med)
          <div class="flex items-center gap-4 p-4 bg-sky-50 rounded-2xl border border-sky-100 mb-3">
            <div class="w-12 h-12 bg-sky-200 rounded-xl flex items-center justify-center text-2xl">💊</div>
            <div class="flex-1">
              <div class="font-bold text-lg text-gray-800">{{ $med->name }}</div>
              <div class="text-gray-500 text-sm">
                Jusqu'au {{ \Carbon\Carbon::parse($med->end_date)->format('d/m/Y') }}
              </div>
            </div>
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-bold">Actif</span>
          </div>
        @empty
          <div class="text-center py-8 text-gray-400">
            <div class="text-5xl mb-3">💊</div>
            <p class="text-lg">Aucun médicament actif.</p>
            <a href="{{ route('medications.create') }}" class="inline-block mt-3 text-sky-600 font-bold hover:underline">
              + Ajouter un médicament
            </a>
          </div>
        @endforelse
      </div>

      {{-- Bannière + prises du jour --}}
      <div class="space-y-6">
        <div class="card overflow-hidden relative" style="height:180px">
          <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=700&q=80" class="w-full h-full object-cover" alt="Santé"/>
          <div class="absolute inset-0 bg-gradient-to-r from-sky-900/70 to-transparent flex items-center pl-8">
            <div class="text-white">
              <div class="text-2xl font-bold" style="font-family:'Playfair Display',serif">
                Bravo, {{ auth()->user()->name }} !
              </div>
              <div class="text-sky-200 text-base mt-1">
                Vous avez {{ $totalTodayTakes }} prise(s)<br>enregistrée(s) aujourd'hui
              </div>
            </div>
          </div>
        </div>

        {{-- Prises du jour --}}
        <div class="card p-6">
          <h2 class="text-2xl font-bold text-gray-700 mb-4">Prises du jour</h2>
          @forelse($todayTakes as $take)
            <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition mb-2">
              <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-xl">✅</div>
              <div class="flex-1">
                <div class="font-bold text-gray-800">{{ $take->medication->name ?? 'Médicament' }}</div>
                <div class="text-gray-500 text-sm">
                  Pris à {{ \Carbon\Carbon::parse($take->taken_at)->format('H:i') }}
                </div>
              </div>
            </div>
          @empty
            <div class="text-center py-4 text-gray-400">
              <p>Aucune prise enregistrée aujourd'hui.</p>
              <a href="{{ route('takes.create') }}" class="inline-block mt-2 text-sky-600 font-bold hover:underline text-sm">
                + Enregistrer une prise
              </a>
            </div>
          @endforelse
        </div>
      </div>

    </div>
  </main>

</body>
</html>