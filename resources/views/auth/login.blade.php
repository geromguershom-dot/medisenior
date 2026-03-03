{{-- resources/views/auth/login.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Connexion</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; }
    h1,h2 { font-family: 'Playfair Display', serif; }
    input:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,0.15); }
  </style>
</head>
<body class="min-h-screen flex">

  {{-- ===== LEFT PANEL ===== --}}
  <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
    <img
      src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=800&q=80"
      alt="Personnes âgées bien-être"
      class="w-full h-full object-cover"
    />
    <div class="absolute inset-0 bg-gradient-to-br from-sky-700/80 to-blue-900/60 flex flex-col justify-between p-12">
      <div class="flex items-center gap-3 text-white">
        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sky-600 text-2xl">💊</div>
        <span class="text-3xl font-bold" style="font-family:'Playfair Display',serif">MediSenior</span>
      </div>
      <div class="text-white">
        <h2 class="text-4xl font-bold mb-4">Votre santé,<br>notre priorité</h2>
        <p class="text-sky-200 text-xl leading-relaxed">
          Ne manquez plus jamais une prise de médicament grâce à nos rappels intelligents et notre suivi personnalisé.
        </p>
        <div class="mt-8 flex items-center gap-4">
          <div class="flex -space-x-3">
            <img src="https://i.pravatar.cc/36?img=5" class="w-9 h-9 rounded-full border-2 border-white" alt=""/>
            <img src="https://i.pravatar.cc/36?img=12" class="w-9 h-9 rounded-full border-2 border-white" alt=""/>
            <img src="https://i.pravatar.cc/36?img=20" class="w-9 h-9 rounded-full border-2 border-white" alt=""/>
          </div>
          <span class="text-sky-100 text-base">+2 000 personnes nous font confiance</span>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== RIGHT PANEL ===== --}}
  <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 p-8">
    <div class="w-full max-w-md">

      {{-- Logo mobile --}}
      <div class="text-center mb-8 lg:hidden">
        <div class="inline-flex items-center gap-3 mb-4">
          <div class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center text-white text-2xl">💊</div>
          <span class="text-3xl font-bold text-sky-700" style="font-family:'Playfair Display',serif">MediSenior</span>
        </div>
      </div>

      {{-- Message de succès (après inscription) --}}
      @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 text-base flex items-center gap-3">
          <span class="text-2xl">✅</span> {{ session('success') }}
        </div>
      @endif

      {{-- Erreurs de connexion --}}
      @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl mb-6 text-base flex items-center gap-3">
          <span class="text-2xl">⚠️</span> {{ $errors->first() }}
        </div>
      @endif

      <h1 class="text-4xl font-bold text-gray-800 mb-2">Bon retour !</h1>
      <p class="text-gray-500 text-xl mb-8">Connectez-vous pour accéder à vos médicaments</p>

      <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf

        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="email">Adresse e-mail</label>
          <input
            type="email"
            id="email"
            name="email"
            required
            placeholder="paulette@exemple.fr"
            value="{{ old('email') }}"
            class="w-full border-2 {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }} rounded-2xl px-5 py-4 text-lg transition"
          />
        </div>

        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="password">Mot de passe</label>
          <input
            type="password"
            id="password"
            name="password"
            required
            placeholder="••••••••"
            class="w-full border-2 border-gray-200 bg-white rounded-2xl px-5 py-4 text-lg transition"
          />
        </div>

        <button type="submit"
          class="w-full bg-sky-500 hover:bg-sky-600 active:scale-95 text-white font-bold text-xl py-4 rounded-2xl shadow-lg transition mt-2">
          Se connecter →
        </button>
      </form>

      <p class="text-center text-gray-500 text-lg mt-6">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="text-sky-600 font-bold hover:underline">S'inscrire gratuitement</a>
      </p>

    </div>
  </div>

</body>
</html>