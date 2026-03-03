{{-- resources/views/pages/takes/index.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Mes prises</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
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

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-4xl font-bold text-gray-800">Mes prises</h1>
        <p class="text-gray-500 text-xl mt-1">Historique de toutes vos prises de médicaments</p>
      </div>
      <a href="{{ route('takes.create') }}"
        class="flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white font-bold text-lg px-6 py-3 rounded-2xl shadow-lg transition">
        <span class="text-2xl">+</span> Enregistrer une prise
      </a>
    </div>

    {{-- Message succès --}}
    @if(session('success'))
      <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
        <span class="text-2xl">✅</span> {{ session('success') }}
      </div>
    @endif

    {{-- Stats rapides --}}
    @php
      $todayCount = $takes->filter(fn($t) => \Carbon\Carbon::parse($t->taken_at)->isToday())->count();
      $weekCount  = $takes->filter(fn($t) => \Carbon\Carbon::parse($t->taken_at)->isCurrentWeek())->count();
      $totalCount = $takes->count();
    @endphp

    <div class="grid grid-cols-3 gap-6 mb-8">
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-sky-600 mb-1">{{ $todayCount }}</div>
        <div class="text-gray-500 font-semibold">Prises aujourd'hui</div>
      </div>
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-green-600 mb-1">{{ $weekCount }}</div>
        <div class="text-gray-500 font-semibold">Prises cette semaine</div>
      </div>
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-amber-600 mb-1">{{ $totalCount }}</div>
        <div class="text-gray-500 font-semibold">Total des prises</div>
      </div>
    </div>

    {{-- Liste des prises --}}
    <div class="card p-6">
      <h2 class="text-2xl font-bold text-gray-700 mb-6">Historique des prises</h2>

      @forelse($takes as $take)
        @php
          $isToday = \Carbon\Carbon::parse($take->taken_at)->isToday();
        @endphp
        <div class="flex items-center gap-5 p-4 {{ $loop->last ? '' : 'border-b border-gray-100' }} hover:bg-gray-50 rounded-xl transition">

          {{-- Icône --}}
          <div class="w-14 h-14 {{ $isToday ? 'bg-green-100' : 'bg-sky-100' }} rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
            {{ $isToday ? '✅' : '💊' }}
          </div>

          {{-- Infos --}}
          <div class="flex-1">
            <div class="font-bold text-lg text-gray-800">
              {{ $take->medication ? $take->medication->name : 'Médicament supprimé' }}
            </div>
            <div class="text-gray-500 text-base">
              {{ $take->medication ? $take->medication->dosage : '' }}
            </div>
            @if($take->notes)
              <div class="text-gray-400 text-sm mt-1">📝 {{ $take->notes }}</div>
            @endif
          </div>

          {{-- Date et heure --}}
          <div class="text-right flex-shrink-0">
            <div class="font-bold text-lg text-gray-700">
              {{ \Carbon\Carbon::parse($take->taken_at)->format('H:i') }}
            </div>
            <div class="text-gray-400 text-sm">
              {{ \Carbon\Carbon::parse($take->taken_at)->format('d/m/Y') }}
            </div>
            @if($isToday)
              <span class="inline-block bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full mt-1">
                Aujourd'hui
              </span>
            @endif
          </div>

        </div>
      @empty
        <div class="text-center py-16">
          <div class="text-8xl mb-6">✅</div>
          <h2 class="text-3xl font-bold text-gray-600 mb-3">Aucune prise enregistrée</h2>
          <p class="text-gray-400 text-xl mb-8">Commencez par enregistrer votre première prise</p>
          <a href="{{ route('takes.create') }}"
            class="inline-block bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl px-8 py-4 rounded-2xl shadow-lg transition">
            + Enregistrer une prise
          </a>
        </div>
      @endforelse
    </div>

  </main>

</body>
</html>