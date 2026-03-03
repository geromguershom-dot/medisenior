{{-- resources/views/auth/register.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Créer un compte</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; }
    h1,h2 { font-family: 'Playfair Display', serif; }
    input:focus, select:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,0.15); }
    .feature-item { transition: transform 0.2s; }
    .feature-item:hover { transform: translateX(6px); }
  </style>
</head>
<body class="min-h-screen flex bg-gray-50">

  {{-- ===== LEFT PANEL ===== --}}
  <div class="hidden lg:flex lg:w-5/12 relative overflow-hidden flex-col">
    <img
      src="https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=800&q=80"
      alt="Personne âgée heureuse"
      class="w-full h-full object-cover absolute inset-0"
    />
    <div class="absolute inset-0 bg-gradient-to-b from-sky-800/85 via-sky-700/75 to-blue-900/90"></div>
    <div class="relative z-10 flex flex-col justify-between h-full p-10">
      <div class="flex items-center gap-3 text-white">
        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sky-600 text-2xl shadow-lg">💊</div>
        <span class="text-3xl font-bold" style="font-family:'Playfair Display',serif">MediSenior</span>
      </div>
      <div class="text-white">
        <h2 class="text-4xl font-bold mb-4 leading-tight">Rejoignez des milliers<br/>de personnes<br/>en bonne santé</h2>
        <p class="text-sky-200 text-lg mb-10 leading-relaxed">
          Créez votre compte gratuitement et commencez à gérer vos médicaments en toute simplicité.
        </p>
        <div class="space-y-4">
          <div class="feature-item flex items-center gap-4">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-xl flex-shrink-0">✅</div>
            <span class="text-sky-100 text-lg">Rappels automatiques personnalisés</span>
          </div>
          <div class="feature-item flex items-center gap-4">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-xl flex-shrink-0">📊</div>
            <span class="text-sky-100 text-lg">Suivi complet de votre traitement</span>
          </div>
          <div class="feature-item flex items-center gap-4">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-xl flex-shrink-0">🔒</div>
            <span class="text-sky-100 text-lg">Données sécurisées et confidentielles</span>
          </div>
          <div class="feature-item flex items-center gap-4">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-xl flex-shrink-0">🆓</div>
            <span class="text-sky-100 text-lg">100% gratuit, sans engagement</span>
          </div>
        </div>
      </div>
      <div class="bg-white/10 backdrop-blur rounded-2xl p-5 border border-white/20">
        <p class="text-white text-base italic mb-3">"MediSenior a changé ma vie. Je ne rate plus jamais mes médicaments !"</p>
        <div class="flex items-center gap-3">
          <img src="https://i.pravatar.cc/36?img=47" class="w-9 h-9 rounded-full border-2 border-white/50" alt=""/>
          <div>
            <div class="text-white font-bold text-sm">Paulette, 74 ans</div>
            <div class="text-sky-300 text-xs">Utilisatrice depuis 2024</div>
          </div>
          <div class="ml-auto text-yellow-300 text-lg">★★★★★</div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== RIGHT PANEL ===== --}}
  <div class="w-full lg:w-7/12 flex items-center justify-center p-8 overflow-y-auto">
    <div class="w-full max-w-lg">

      {{-- Logo mobile --}}
      <div class="text-center mb-6 lg:hidden">
        <div class="inline-flex items-center gap-3">
          <div class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center text-white text-2xl">💊</div>
          <span class="text-3xl font-bold text-sky-700" style="font-family:'Playfair Display',serif">MediSenior</span>
        </div>
      </div>

      {{-- Message de succès --}}
      @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-6 text-base flex items-center gap-3">
          <span class="text-2xl">✅</span> {{ session('success') }}
        </div>
      @endif

      {{-- Erreurs de validation --}}
      @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-2xl mb-6 text-base">
          <strong class="flex items-center gap-2 mb-2"><span class="text-xl">⚠️</span> Oups ! Corrigez les erreurs suivantes :</strong>
          <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <h1 class="text-4xl font-bold text-gray-800 mb-1">Créer mon compte</h1>
      <p class="text-gray-500 text-xl mb-8">C'est rapide, simple et gratuit !</p>

      <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Nom complet --}}
        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="name">Nom complet *</label>
          <input
            type="text"
            id="name"
            name="name"
            required
            placeholder="Ex: Paulette Martin"
            value="{{ old('name') }}"
            class="w-full border-2 {{ $errors->has('name') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }} rounded-2xl px-5 py-4 text-lg transition"
          />
          @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Email --}}
        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="email">Adresse e-mail *</label>
          <input
            type="email"
            id="email"
            name="email"
            required
            placeholder="paulette@exemple.fr"
            value="{{ old('email') }}"
            class="w-full border-2 {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }} rounded-2xl px-5 py-4 text-lg transition"
          />
          @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Téléphone --}}
        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="phone">Téléphone</label>
          <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="Ex: +237 6 12 34 56 78"
            value="{{ old('phone') }}"
            class="w-full border-2 border-gray-200 bg-white rounded-2xl px-5 py-4 text-lg transition"
          />
        </div>

        {{-- Date de naissance --}}
        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="date_of_birth">Date de naissance</label>
          <input
            type="date"
            id="date_of_birth"
            name="date_of_birth"
            value="{{ old('date_of_birth') }}"
            class="w-full border-2 border-gray-200 bg-white rounded-2xl px-5 py-4 text-lg transition"
          />
        </div>

        {{-- Mot de passe --}}
        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="password">Mot de passe *</label>
          <div class="relative">
            <input
              type="password"
              id="password"
              name="password"
              required
              placeholder="Minimum 8 caractères"
              class="w-full border-2 {{ $errors->has('password') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }} rounded-2xl px-5 py-4 text-lg transition pr-14"
            />
            <button type="button" onclick="togglePassword('password')"
              class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-sky-500 text-xl transition">👁</button>
          </div>
          {{-- Barre de force --}}
          <div class="mt-2 flex gap-1">
            <div class="flex-1 h-1.5 rounded-full bg-gray-200" id="str1"></div>
            <div class="flex-1 h-1.5 rounded-full bg-gray-200" id="str2"></div>
            <div class="flex-1 h-1.5 rounded-full bg-gray-200" id="str3"></div>
            <div class="flex-1 h-1.5 rounded-full bg-gray-200" id="str4"></div>
          </div>
          @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Confirmation mot de passe --}}
        <div>
          <label class="block text-gray-700 font-bold text-lg mb-2" for="password_confirmation">Confirmer le mot de passe *</label>
          <div class="relative">
            <input
              type="password"
              id="password_confirmation"
              name="password_confirmation"
              required
              placeholder="••••••••"
              class="w-full border-2 border-gray-200 bg-white rounded-2xl px-5 py-4 text-lg transition pr-14"
            />
            <button type="button" onclick="togglePassword('password_confirmation')"
              class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-sky-500 text-xl transition">👁</button>
          </div>
        </div>

        {{-- Bouton soumettre --}}
        <button type="submit"
          class="w-full bg-sky-500 hover:bg-sky-600 active:scale-95 text-white font-bold text-xl py-5 rounded-2xl shadow-lg transition mt-2">
          Créer mon compte →
        </button>
      </form>

      <p class="text-center text-gray-500 text-lg mt-6">
        Déjà un compte ?
        <a href="{{ route('login') }}" class="text-sky-600 font-bold hover:underline">Se connecter</a>
      </p>

    </div>
  </div>

  <script>
    function togglePassword(id) {
      const input = document.getElementById(id);
      input.type = input.type === 'password' ? 'text' : 'password';
    }

    document.getElementById('password').addEventListener('input', function() {
      const val = this.value;
      const bars = ['str1','str2','str3','str4'];
      const colors = ['bg-red-400','bg-orange-400','bg-yellow-400','bg-green-500'];
      let strength = 0;
      if (val.length >= 8) strength++;
      if (/[A-Z]/.test(val)) strength++;
      if (/[0-9]/.test(val)) strength++;
      if (/[^A-Za-z0-9]/.test(val)) strength++;
      bars.forEach((id, i) => {
        const el = document.getElementById(id);
        el.className = `flex-1 h-1.5 rounded-full ${i < strength ? colors[strength-1] : 'bg-gray-200'}`;
      });
    });
  </script>

</body>
</html>