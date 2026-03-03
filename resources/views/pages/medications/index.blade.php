{{-- resources/views/pages/medications/index.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Mes médicaments</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    .med-card { transition: all 0.3s; }
    .med-card:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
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

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-4xl font-bold text-gray-800">Mes médicaments</h1>
        <p class="text-gray-500 text-xl mt-1">Gérez tous vos traitements en cours</p>
      </div>
      <a href="{{ route('medications.create') }}"
        class="flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white font-bold text-lg px-6 py-3 rounded-2xl shadow-lg transition">
        <span class="text-2xl">+</span> Ajouter un médicament
      </a>
    </div>

    {{-- Messages --}}
    @if(session('success'))
      <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
        <span class="text-2xl">✅</span> {{ session('success') }}
      </div>
    @endif

    {{-- Grille médicaments --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

      @forelse($medications as $med)
        {{-- Couleur selon statut --}}
        @php
          $isActive = $med->end_date && \Carbon\Carbon::parse($med->end_date)->isFuture();
          $isExpiringSoon = $med->end_date && \Carbon\Carbon::parse($med->end_date)->diffInDays(now()) <= 7 && $isActive;
          $borderColor = $isExpiringSoon ? 'border-amber-400' : ($isActive ? 'border-sky-400' : 'border-gray-300');
          $badgeColor = $isExpiringSoon ? 'bg-amber-100 text-amber-700' : ($isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500');
          $badgeText = $isExpiringSoon ? 'Expire bientôt' : ($isActive ? 'Actif' : 'Terminé');
        @endphp

        <div class="card med-card p-6 border-l-4 {{ $borderColor }}">
          <div class="flex items-start justify-between mb-4">
            <div class="w-14 h-14 bg-sky-100 rounded-2xl flex items-center justify-center text-3xl">💊</div>
            <span class="{{ $badgeColor }} px-3 py-1 rounded-full text-sm font-bold">{{ $badgeText }}</span>
          </div>

          <h3 class="text-2xl font-bold text-gray-800 mb-1">{{ $med->name }}</h3>
          <p class="text-gray-500 mb-1">{{ $med->dosage }}</p>
          <p class="text-gray-400 text-sm mb-4">{{ $med->frequency }}</p>

          <div class="space-y-1 text-sm text-gray-500 mb-5">
            @if($med->start_date)
              <div>📅 Du {{ \Carbon\Carbon::parse($med->start_date)->format('d/m/Y') }}
                @if($med->end_date)
                  au {{ \Carbon\Carbon::parse($med->end_date)->format('d/m/Y') }}
                @endif
              </div>
            @endif
            @if($med->notes)
              <div>📝 {{ $med->notes }}</div>
            @endif
            @if($med->description)
              <div>ℹ️ {{ $med->description }}</div>
            @endif
          </div>

          <div class="flex gap-3">
            <a href="{{ route('medications.edit', $med) }}"
              class="flex-1 text-center px-4 py-2 border-2 border-sky-300 text-sky-600 font-bold rounded-xl hover:bg-sky-50 transition text-base">
              ✏️ Modifier
            </a>
            <form action="{{ route('medications.destroy', $med) }}" method="POST" class="flex-1"
              onsubmit="return confirm('Supprimer ce médicament ?')">
              @csrf
              @method('DELETE')
              <button class="w-full px-4 py-2 border-2 border-red-200 text-red-500 font-bold rounded-xl hover:bg-red-50 transition text-base">
                🗑 Supprimer
              </button>
            </form>
          </div>
        </div>

      @empty
        {{-- Aucun médicament --}}
        <div class="col-span-3 text-center py-20">
          <div class="text-8xl mb-6">💊</div>
          <h2 class="text-3xl font-bold text-gray-600 mb-3">Aucun médicament</h2>
          <p class="text-gray-400 text-xl mb-8">Commencez par ajouter votre premier médicament</p>
          <a href="{{ route('medications.create') }}"
            class="inline-block bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl px-8 py-4 rounded-2xl shadow-lg transition">
            + Ajouter un médicament
          </a>
        </div>
      @endforelse

      {{-- Carte ajouter --}}
      @if($medications->count() > 0)
        <a href="{{ route('medications.create') }}"
          class="card med-card p-6 border-2 border-dashed border-sky-200 flex flex-col items-center justify-center text-center min-h-64 hover:border-sky-400 transition">
          <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center text-4xl mb-4">+</div>
          <div class="font-bold text-xl text-sky-600">Ajouter un médicament</div>
          <div class="text-gray-400 mt-1">Cliquez pour ajouter</div>
        </a>
      @endif

    </div>
  </main>

</body>
</html>