<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediSenior — Votre compagnon médicaments</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Nunito', sans-serif; }
    h1,h2,h3 { font-family: 'Playfair Display', serif; }
    .hero-bg { background: linear-gradient(135deg, #e0f2fe 0%, #f0fdf4 50%, #fef9c3 100%); }
    .pill-float { animation: float 3s ease-in-out infinite; }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
    .card-hover { transition: transform 0.3s, box-shadow 0.3s; }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
    .img-hover { transition: transform 0.4s; overflow: hidden; }
    .img-hover:hover img { transform: scale(1.05); }
    .img-hover img { transition: transform 0.4s; }
  </style>
</head>
<body class="bg-white text-gray-800">

  <!-- NAVBAR -->
  <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-sky-100 shadow-sm">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-sky-500 rounded-full flex items-center justify-center text-white text-xl">💊</div>
        <span class="text-2xl font-bold text-sky-700" style="font-family:'Playfair Display',serif">MediSenior</span>
      </div>
      <div class="hidden md:flex items-center gap-8 text-gray-600 font-semibold text-lg">
        <a href="#" class="hover:text-sky-600 transition">Accueil</a>
        <a href="#fonctionnalites" class="hover:text-sky-600 transition">Fonctionnalités</a>
        <a href="#galerie" class="hover:text-sky-600 transition">Galerie</a>
        <a href="#temoignages" class="hover:text-sky-600 transition">Témoignages</a>
      </div>
      <div class="flex gap-3">
        <a href="{{ route('login') }}" class="px-5 py-2 rounded-full border-2 border-sky-500 text-sky-600 font-bold hover:bg-sky-50 transition text-lg">Connexion</a>
        <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-sky-500 text-white font-bold hover:bg-sky-600 transition text-lg shadow">S'inscrire</a>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero-bg min-h-screen flex items-center">
    <div class="max-w-6xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-16 items-center">
      <div>
        <span class="inline-block bg-sky-100 text-sky-700 font-bold px-4 py-1 rounded-full text-base mb-6">✨ Simple. Fiable. Bienveillant.</span>
        <h1 class="text-5xl md:text-6xl font-bold text-gray-800 leading-tight mb-6">
          Gérez vos <span class="text-sky-500">médicaments</span> en toute sérénité
        </h1>
        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
          MediSenior vous rappelle quand prendre vos médicaments, suit votre traitement et vous donne la paix de l'esprit — à vous et à vos proches.
        </p>
        <div class="flex flex-wrap gap-4">
          <a href="{{ route('register') }}" class="px-8 py-4 bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl rounded-full shadow-lg transition">
            Commencer gratuitement →
          </a>
          <a href="#fonctionnalites" class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold text-xl rounded-full hover:border-sky-400 hover:text-sky-600 transition">
            En savoir plus
          </a>
        </div>
        <div class="mt-10 flex items-center gap-6 text-gray-500 text-base">
          <div class="flex -space-x-3">
            <img src="https://images.unsplash.com/photo-1566616213894-2d4e1baee5d8?w=40&h=40&fit=crop&crop=face" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt=""/>
            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=40&h=40&fit=crop&crop=face" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt=""/>
            <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=40&h=40&fit=crop&crop=face" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt=""/>
          </div>
          <span>+2 000 personnes nous font confiance chaque jour</span>
        </div>
      </div>

      <!-- Photo hero -->
      <div class="flex justify-center">
        <div class="relative">
          <div class="w-80 h-80 bg-sky-200 rounded-full flex items-center justify-center shadow-2xl overflow-hidden">
            <img
              src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=500&q=80"
              alt="Personne âgée avec médicaments"
              class="w-full h-full object-cover"
            />
          </div>
          <div class="pill-float absolute -top-4 -left-8 bg-white rounded-2xl shadow-lg px-4 py-3 flex items-center gap-3">
            <span class="text-3xl">⏰</span>
            <div>
              <div class="font-bold text-sky-700">08:00</div>
              <div class="text-xs text-gray-500">Rappel médicament</div>
            </div>
          </div>
          <div class="pill-float absolute -bottom-4 -right-6 bg-white rounded-2xl shadow-lg px-4 py-3 flex items-center gap-3" style="animation-delay:1.5s">
            <span class="text-3xl">✅</span>
            <div>
              <div class="font-bold text-green-600">Pris aujourd'hui</div>
              <div class="text-xs text-gray-500">3 médicaments</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BANDEAU PHOTOS -->
  <section class="py-6 bg-white overflow-hidden">
    <div class="flex gap-4 animate-none">
      <div class="grid grid-cols-5 gap-4 max-w-6xl mx-auto px-6 w-full">
        <div class="img-hover rounded-2xl overflow-hidden h-48">
          <img src="https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?w=300&q=70" class="w-full h-full object-cover" alt="Senior heureux"/>
        </div>
        <div class="img-hover rounded-2xl overflow-hidden h-48">
          <img src="https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=300&q=70" class="w-full h-full object-cover" alt="Personne âgée"/>
        </div>
        <div class="img-hover rounded-2xl overflow-hidden h-48">
          <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=300&q=70" class="w-full h-full object-cover" alt="Senior santé"/>
        </div>
        <div class="img-hover rounded-2xl overflow-hidden h-48">
          <img src="https://images.unsplash.com/photo-1551190822-a9333d879b1f?w=300&q=70" class="w-full h-full object-cover" alt="Médecin senior"/>
        </div>
        <div class="img-hover rounded-2xl overflow-hidden h-48">
          <img src="https://images.unsplash.com/photo-1609220136736-443140cffec6?w=300&q=70" class="w-full h-full object-cover" alt="Couple âgé"/>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section id="fonctionnalites" class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Tout ce dont vous avez besoin</h2>
        <p class="text-xl text-gray-500">Conçu spécialement pour être simple et agréable à utiliser</p>
      </div>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="card-hover bg-gradient-to-br from-sky-50 to-blue-100 rounded-3xl p-8 text-center border border-sky-100">
          <div class="text-6xl mb-4">💊</div>
          <h3 class="text-2xl font-bold text-sky-800 mb-3">Gestion des médicaments</h3>
          <p class="text-gray-600 text-lg">Ajoutez, modifiez et suivez tous vos médicaments en un seul endroit facilement.</p>
        </div>
        <div class="card-hover bg-gradient-to-br from-green-50 to-emerald-100 rounded-3xl p-8 text-center border border-green-100">
          <div class="text-6xl mb-4">🔔</div>
          <h3 class="text-2xl font-bold text-green-800 mb-3">Rappels intelligents</h3>
          <p class="text-gray-600 text-lg">Recevez des rappels aux bonnes heures pour ne jamais oublier une prise.</p>
        </div>
        <div class="card-hover bg-gradient-to-br from-amber-50 to-yellow-100 rounded-3xl p-8 text-center border border-yellow-100">
          <div class="text-6xl mb-4">📊</div>
          <h3 class="text-2xl font-bold text-amber-800 mb-3">Suivi des prises</h3>
          <p class="text-gray-600 text-lg">Consultez l'historique complet de vos prises et partagez-le avec votre médecin.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- GALERIE PHOTOS -->
  <section id="galerie" class="py-24 bg-sky-50">
    <div class="max-w-6xl mx-auto px-6">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Ils vivent mieux avec MediSenior</h2>
        <p class="text-xl text-gray-500">Des personnes comme vous qui ont repris le contrôle de leur santé</p>
      </div>

      {{-- Grille photos --}}
      <div class="grid grid-cols-2 md:grid-cols-3 gap-6">

        {{-- Grande photo gauche --}}
        <div class="img-hover rounded-3xl overflow-hidden row-span-2 shadow-lg" style="height: 480px">
          <img
            src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=500&q=80"
            class="w-full h-full object-cover"
            alt="Femme âgée souriante"
          />
        </div>

        <div class="img-hover rounded-3xl overflow-hidden shadow-lg" style="height: 225px">
          <img
            src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=500&q=80"
            class="w-full h-full object-cover"
            alt="Couple de seniors"
          />
        </div>

        <div class="img-hover rounded-3xl overflow-hidden shadow-lg" style="height: 225px">
          <img
            src="https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?w=500&q=80"
            class="w-full h-full object-cover"
            alt="Senior actif"
          />
        </div>

        <div class="img-hover rounded-3xl overflow-hidden shadow-lg" style="height: 225px">
          <img
            src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=500&q=80"
            class="w-full h-full object-cover"
            alt="Personne âgée santé"
          />
        </div>

        <div class="img-hover rounded-3xl overflow-hidden shadow-lg" style="height: 225px">
          <img
            src="https://images.unsplash.com/photo-1609220136736-443140cffec6?w=500&q=80"
            class="w-full h-full object-cover"
            alt="Grand-mère heureuse"
          />
        </div>

        {{-- Grande photo bas --}}
        <div class="img-hover rounded-3xl overflow-hidden shadow-lg col-span-2" style="height: 260px">
          <img
            src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=900&q=80"
            class="w-full h-full object-cover"
            alt="Seniors ensemble"
          />
        </div>

        <div class="img-hover rounded-3xl overflow-hidden shadow-lg" style="height: 260px">
          <img
            src="https://images.unsplash.com/photo-1551190822-a9333d879b1f?w=500&q=80"
            class="w-full h-full object-cover"
            alt="Médecin et patient âgé"
          />
        </div>

      </div>
    </div>
  </section>

  <!-- SECTION PHOTO + TEXTE -->
  <section class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
      <div class="grid grid-cols-2 gap-4">
        <div class="img-hover rounded-3xl overflow-hidden shadow-lg" style="height:220px">
          <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=400&q=80"
            class="w-full h-full object-cover" alt="Senior souriant"/>
        </div>
        <div class="img-hover rounded-3xl overflow-hidden shadow-lg mt-8" style="height:220px">
          <img src="https://images.unsplash.com/photo-1566616213894-2d4e1baee5d8?w=400&q=80"
            class="w-full h-full object-cover" alt="Personne âgée heureuse"/>
        </div>
        <div class="img-hover rounded-3xl overflow-hidden shadow-lg col-span-2" style="height:200px">
          <img src="https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=800&q=80"
            class="w-full h-full object-cover" alt="Couple senior"/>
        </div>
      </div>
      <div>
        <span class="inline-block bg-green-100 text-green-700 font-bold px-4 py-1 rounded-full text-base mb-6">💚 Votre bien-être, notre mission</span>
        <h2 class="text-4xl font-bold text-gray-800 mb-6">Une application pensée pour les seniors</h2>
        <p class="text-xl text-gray-600 mb-6 leading-relaxed">
          Nous avons conçu MediSenior avec et pour les personnes âgées. Interface grande et lisible, rappels clairs, et une simplicité qui ne laisse personne de côté.
        </p>
        <ul class="space-y-4 text-lg text-gray-600">
          <li class="flex items-center gap-3"><span class="text-2xl">👁</span> Interface grande et lisible</li>
          <li class="flex items-center gap-3"><span class="text-2xl">🔔</span> Rappels sonores et visuels</li>
          <li class="flex items-center gap-3"><span class="text-2xl">👨‍👩‍👧</span> Partage avec la famille</li>
          <li class="flex items-center gap-3"><span class="text-2xl">🔒</span> Données sécurisées</li>
        </ul>
        <a href="{{ route('register') }}"
          class="inline-block mt-8 px-8 py-4 bg-sky-500 hover:bg-sky-600 text-white font-bold text-xl rounded-full shadow-lg transition">
          Essayer gratuitement →
        </a>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section id="temoignages" class="py-24 bg-sky-50">
    <div class="max-w-5xl mx-auto px-6">
      <h2 class="text-4xl font-bold text-center text-gray-800 mb-16">Ce qu'ils disent de nous</h2>
      <div class="grid md:grid-cols-2 gap-8">

        <div class="bg-white rounded-3xl p-8 shadow-md card-hover">
          <div class="flex items-center gap-4 mb-5">
            <img
              src="https://images.unsplash.com/photo-1566616213894-2d4e1baee5d8?w=80&h=80&fit=crop&crop=face"
              class="w-16 h-16 rounded-full object-cover border-2 border-sky-200" alt="Paulette"/>
            <div>
              <div class="font-bold text-lg">Paulette, 74 ans</div>
              <div class="text-yellow-400 text-xl">★★★★★</div>
            </div>
          </div>
          <p class="text-gray-600 text-lg italic">"Depuis que j'utilise MediSenior, je n'oublie plus jamais mes médicaments. C'est très simple à utiliser, même pour moi !"</p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-md card-hover">
          <div class="flex items-center gap-4 mb-5">
            <img
              src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=80&h=80&fit=crop&crop=face"
              class="w-16 h-16 rounded-full object-cover border-2 border-sky-200" alt="Henri"/>
            <div>
              <div class="font-bold text-lg">Henri, 80 ans</div>
              <div class="text-yellow-400 text-xl">★★★★★</div>
            </div>
          </div>
          <p class="text-gray-600 text-lg italic">"L'application est grande et facile à lire. Ma fille est rassurée de savoir que je prends bien mes médicaments chaque jour."</p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-md card-hover">
          <div class="flex items-center gap-4 mb-5">
            <img
              src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=80&h=80&fit=crop&crop=face"
              class="w-16 h-16 rounded-full object-cover border-2 border-sky-200" alt="Marguerite"/>
            <div>
              <div class="font-bold text-lg">Marguerite, 68 ans</div>
              <div class="text-yellow-400 text-xl">★★★★★</div>
            </div>
          </div>
          <p class="text-gray-600 text-lg italic">"Mon médecin est impressionné par mon suivi. Je lui montre l'historique à chaque consultation, c'est très pratique !"</p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-md card-hover">
          <div class="flex items-center gap-4 mb-5">
            <img
              src="https://images.unsplash.com/photo-1609220136736-443140cffec6?w=80&h=80&fit=crop&crop=face"
              class="w-16 h-16 rounded-full object-cover border-2 border-sky-200" alt="Georges"/>
            <div>
              <div class="font-bold text-lg">Georges, 77 ans</div>
              <div class="text-yellow-400 text-xl">★★★★★</div>
            </div>
          </div>
          <p class="text-gray-600 text-lg italic">"J'avais peur que ce soit compliqué mais c'est très intuitif. En 5 minutes j'avais tout configuré. Bravo !"</p>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-24 bg-gradient-to-r from-sky-500 to-blue-600 text-white text-center relative overflow-hidden">
    <img
      src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=1200&q=50"
      class="absolute inset-0 w-full h-full object-cover opacity-10"
      alt=""
    />
    <div class="relative z-10">
      <h2 class="text-4xl font-bold mb-4">Commencez dès aujourd'hui, c'est gratuit</h2>
      <p class="text-xl mb-8 opacity-90">Rejoignez des milliers de personnes qui prennent soin de leur santé avec MediSenior</p>
      <a href="{{ route('register') }}" class="inline-block px-10 py-5 bg-white text-sky-600 font-bold text-2xl rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition">
        Créer mon compte →
      </a>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-gray-800 text-gray-400 py-10 text-center">
    <div class="text-2xl mb-2">💊 <span class="text-white font-bold" style="font-family:'Playfair Display',serif">MediSenior</span></div>
    <p class="text-base">© 2026 MediSenior — Tous droits réservés</p>
  </footer>

</body>
</html>