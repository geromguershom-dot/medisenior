{{-- resources/views/pages/reminders/index.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Mes rappels</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    .reminder-card { transition: all 0.3s; }
    .reminder-card:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
    .bell-anim { animation: bell 3s ease-in-out infinite; transform-origin: top center; }
    @keyframes bell { 0%,100%{transform:rotate(0)} 10%,30%{transform:rotate(-10deg)} 20%,40%{transform:rotate(10deg)} 50%{transform:rotate(0)} }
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
      <a href="{{ route('takes.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">✅</span> Prises</a>
      <a href="{{ route('reminders.index') }}" class="flex items-center gap-4 px-4 py-3 bg-white/20 rounded-xl font-bold text-lg"><span class="text-2xl">🔔</span> Rappels</a>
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
        <h1 class="text-4xl font-bold text-gray-800">Mes rappels</h1>
        <p class="text-gray-500 text-xl mt-1">Gérez vos rappels de prise de médicaments</p>
      </div>
      <a href="{{ route('reminders.create') }}"
        class="flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white font-bold text-lg px-6 py-3 rounded-2xl shadow-lg transition">
        <span class="text-2xl">+</span> Nouveau rappel
      </a>
    </div>

    {{-- Message succès --}}
    @if(session('success'))
      <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
        <span class="text-2xl">✅</span> {{ session('success') }}
      </div>
    @endif

    {{-- Stats --}}
    @php
      $activeCount   = $reminders->where('active', true)->count();
      $inactiveCount = $reminders->where('active', false)->count();
      $totalCount    = $reminders->count();
    @endphp

    <div class="grid grid-cols-3 gap-6 mb-8">
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-sky-600 mb-1">{{ $totalCount }}</div>
        <div class="text-gray-500 font-semibold">Total rappels</div>
      </div>
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-green-600 mb-1">{{ $activeCount }}</div>
        <div class="text-gray-500 font-semibold">Rappels actifs</div>
      </div>
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-gray-400 mb-1">{{ $inactiveCount }}</div>
        <div class="text-gray-500 font-semibold">Rappels inactifs</div>
      </div>
    </div>

    {{-- Liste des rappels --}}
    @forelse($reminders as $reminder)
      <div class="card reminder-card p-6 mb-4 flex items-center gap-6
        {{ $reminder->active ? 'border-l-4 border-sky-400' : 'border-l-4 border-gray-200 opacity-70' }}">

        {{-- Icône --}}
        <div class="w-16 h-16 {{ $reminder->active ? 'bg-sky-100' : 'bg-gray-100' }} rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">
          <span class="{{ $reminder->active ? 'bell-anim' : '' }}">🔔</span>
        </div>

        {{-- Infos --}}
        <div class="flex-1">
          <div class="font-bold text-xl text-gray-800">
            {{ $reminder->medication ? $reminder->medication->name : 'Médicament supprimé' }}
          </div>
          <div class="text-gray-500 text-base mt-1">
            ⏰ {{ $reminder->reminder_time }} · {{ $reminder->frequency }}
          </div>
          @if($reminder->notes)
            <div class="text-gray-400 text-sm mt-1">📝 {{ $reminder->notes }}</div>
          @endif
        </div>

        {{-- Statut + toggle --}}
        <div class="flex items-center gap-4 flex-shrink-0">
          <span class="{{ $reminder->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }} px-3 py-1 rounded-full text-sm font-bold">
            {{ $reminder->active ? '✅ Actif' : '⏸ Inactif' }}
          </span>

          {{-- Bouton toggle actif/inactif --}}
          <form action="{{ route('reminders.update', $reminder) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="active" value="{{ $reminder->active ? '0' : '1' }}"/>
            <button type="submit"
              class="{{ $reminder->active ? 'bg-amber-100 hover:bg-amber-200 text-amber-700' : 'bg-sky-100 hover:bg-sky-200 text-sky-700' }} font-bold px-4 py-2 rounded-xl transition text-sm">
              {{ $reminder->active ? '⏸ Désactiver' : '▶ Activer' }}
            </button>
          </form>
        </div>
      </div>

    @empty
      <div class="card text-center py-16">
        <div class="text-8xl mb-6">🔔</div>
        <h2 class="text-3xl font-bold text-gray-600 mb-3">Aucun rappel configuré</h2>
        <p class="text-gray-400 text-xl mb-8">Créez votre premier rappel pour ne plus oublier vos médicaments</p>
        <a href="{{ route('reminders.create') }}"
          class="inline-block bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl px-8 py-4 rounded-2xl shadow-lg transition">
          + Créer un rappel
        </a>
      </div>
    @endforelse

  </main>

</body>
</html>