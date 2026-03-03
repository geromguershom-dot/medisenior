{{-- resources/views/pages/notifications/index.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Notifications</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; background: #f0f9ff; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .sidebar { background: linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%); }
    .card { background: white; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
    .notif-card { transition: all 0.3s; }
    .notif-card:hover { transform: translateX(4px); }
    .unread { border-left: 4px solid #0ea5e9; background: #f0f9ff; }
    .read { border-left: 4px solid #e5e7eb; background: white; opacity: 0.75; }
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
      <a href="{{ route('reminders.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-white/10 rounded-xl font-semibold text-lg transition"><span class="text-2xl">🔔</span> Rappels</a>
      <a href="{{ route('notifications.index') }}" class="flex items-center gap-4 px-4 py-3 bg-white/20 rounded-xl font-bold text-lg relative">
        <span class="text-2xl">📬</span> Notifications
        @php $unread = $notifications->where('read', false)->count(); @endphp
        @if($unread > 0)
          <span class="ml-auto bg-red-400 text-white text-sm font-bold w-6 h-6 rounded-full flex items-center justify-center">
            {{ $unread }}
          </span>
        @endif
      </a>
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
        <h1 class="text-4xl font-bold text-gray-800">Notifications</h1>
        <p class="text-gray-500 text-xl mt-1">
          @if($unread > 0)
            Vous avez <span class="text-sky-600 font-bold">{{ $unread }}</span> notification(s) non lue(s)
          @else
            Toutes vos notifications sont lues ✅
          @endif
        </p>
      </div>

      {{-- Tout marquer comme lu --}}
      @if($unread > 0)
        <form action="#" method="POST">
          @csrf
          <button class="flex items-center gap-2 bg-sky-100 hover:bg-sky-200 text-sky-700 font-bold px-5 py-3 rounded-2xl transition text-base">
            ✅ Tout marquer comme lu
          </button>
        </form>
      @endif
    </div>

    {{-- Message succès --}}
    @if(session('success'))
      <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
        <span class="text-2xl">✅</span> {{ session('success') }}
      </div>
    @endif

    {{-- Stats --}}
    @php
      $totalCount  = $notifications->count();
      $unreadCount = $notifications->where('read', false)->count();
      $readCount   = $notifications->where('read', true)->count();
    @endphp

    <div class="grid grid-cols-3 gap-6 mb-8">
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-sky-600 mb-1">{{ $totalCount }}</div>
        <div class="text-gray-500 font-semibold">Total</div>
      </div>
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-red-500 mb-1">{{ $unreadCount }}</div>
        <div class="text-gray-500 font-semibold">Non lues</div>
      </div>
      <div class="card p-5 text-center">
        <div class="text-4xl font-bold text-green-600 mb-1">{{ $readCount }}</div>
        <div class="text-gray-500 font-semibold">Lues</div>
      </div>
    </div>

    {{-- Liste notifications --}}
    <div class="space-y-3">
      @forelse($notifications as $notification)
        <div class="notif-card rounded-2xl p-5 flex items-center gap-5 shadow-sm
          {{ $notification->read ? 'read' : 'unread' }}">

          {{-- Icône --}}
          <div class="w-14 h-14 {{ $notification->read ? 'bg-gray-100' : 'bg-sky-100' }} rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">
            {{ $notification->read ? '📭' : '📬' }}
          </div>

          {{-- Contenu --}}
          <div class="flex-1">
            <div class="font-bold text-lg {{ $notification->read ? 'text-gray-500' : 'text-gray-800' }}">
              {{ $notification->message ?? 'Notification' }}
            </div>
            <div class="text-gray-400 text-sm mt-1">
              {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
              · {{ \Carbon\Carbon::parse($notification->created_at)->format('d/m/Y à H:i') }}
            </div>
          </div>

          {{-- Statut + bouton --}}
          <div class="flex items-center gap-3 flex-shrink-0">
            @if(!$notification->read)
              <span class="bg-sky-100 text-sky-700 text-xs font-bold px-3 py-1 rounded-full">
                Nouveau
              </span>
              <form action="{{ route('notifications.mark-as-read', $notification->id) }}" method="POST">
                @csrf
                <button type="submit"
                  class="bg-sky-500 hover:bg-sky-600 text-white font-bold px-4 py-2 rounded-xl transition text-sm">
                  ✓ Marquer lu
                </button>
              </form>
            @else
              <span class="bg-gray-100 text-gray-400 text-xs font-bold px-3 py-1 rounded-full">
                Lu
              </span>
            @endif
          </div>

        </div>
      @empty
        <div class="card text-center py-16">
          <div class="text-8xl mb-6">📭</div>
          <h2 class="text-3xl font-bold text-gray-600 mb-3">Aucune notification</h2>
          <p class="text-gray-400 text-xl">Vous n'avez pas encore de notifications.</p>
          <p class="text-gray-400 text-base mt-2">Les rappels de médicaments apparaîtront ici.</p>
        </div>
      @endforelse
    </div>

  </main>

</body>
</html>