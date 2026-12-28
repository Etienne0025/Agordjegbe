<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} : invitations animées</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --wine:#4a102a; --rose:#f2a7b5; --gold:#e3b355; --blush:#fff3f1; --green:#0f5c4a; }
        * { box-sizing:border-box; margin:0; }
        body { font-family:Nunito,system-ui,sans-serif; background:var(--blush); color:var(--wine); line-height:1.6; text-align:center; }
        h1,h2 { font-family:'Great Vibes',cursive; font-weight:400; line-height:1.2; }
        h1 { font-size:clamp(3rem,11vw,6rem); }
        h2 { font-size:clamp(2.4rem,7vw,3.4rem); margin-bottom:1.5rem; }
        nav { position:absolute; inset:0 0 auto; z-index:2; display:flex; justify-content:flex-end; gap:.6rem; padding:1rem; }
        .btn { display:inline-block; padding:.7rem 1.4rem; border-radius:99px; border:2px solid var(--gold); color:#fff; text-decoration:none; font-weight:700; }
        .btn.full { background:var(--gold); color:var(--wine); }
        .btn:hover { transform:translateY(-2px); }
        .hero { position:relative; overflow:hidden; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:1.2rem; padding:5rem 1rem 3rem; color:#fff; background:var(--wine) center/cover; }
        .hero > * { position:relative; }
        .rings { width:min(260px,70vw); fill:none; stroke:var(--gold); stroke-width:7; }
        .rings circle { stroke-dasharray:380; stroke-dashoffset:380; animation:draw 2.2s forwards; }
        .rings circle + circle { animation-delay:.8s; }
        .rings path { fill:var(--rose); stroke:none; transform-origin:100px 22px; animation:beat 1.2s infinite; }
        .fall { position:absolute !important; top:-40px; color:var(--rose); animation:fall linear infinite; }
        section { padding:4rem 1rem; }
        .events { display:flex; flex-wrap:wrap; justify-content:center; gap:2.5rem; }
        .events div { width:150px; font-weight:700; }
        .i { width:1em; height:1em; fill:none; stroke:currentColor; stroke-width:1.5; stroke-linecap:round; stroke-linejoin:round; vertical-align:middle; }
        .events .i { display:block; margin:0 auto .8rem; font-size:4.5rem; color:#b8862f; }
        .fall .i, .fill { fill:currentColor; stroke:none; }
        .love { animation:beat 1.2s infinite; }
        .cake { animation:bounce 1.8s infinite; }
        .dove { animation:fly 3s ease-in-out infinite; }
        .cap { animation:toss 2.4s ease-in-out infinite; }
        .demo { background:var(--green); color:#fff; }
        .env { position:relative; width:280px; height:180px; margin:6rem auto 1.5rem; border:0; background:none; cursor:pointer; perspective:700px; }
        .env i { position:absolute; inset:0; }
        .back { background:#d9bd85; }
        .letter { inset:12px 14px !important; background:#fff; color:var(--wine); font:italic 1.1rem Georgia,serif; padding-top:1.5rem; transition:transform .9s .4s; }
        .front { background:#efdcb0; clip-path:polygon(0 0,50% 58%,100% 0,100% 100%,0 100%); }
        .flap { background:#e5cc98; clip-path:polygon(0 0,100% 0,50% 60%); transform-origin:top; transition:transform .5s; }
        .env.open .flap { transform:rotateX(180deg); opacity:0; }
        .env.open .letter { transform:translateY(-95px); }
        .steps { max-width:34rem; margin:auto; padding-left:1.2rem; text-align:left; font-size:1.1rem; }
        .steps li { margin-bottom:.8rem; }
        footer { padding:2rem 1rem; background:var(--wine); color:#fff; }
        a:focus-visible, button:focus-visible { outline:3px solid var(--rose); outline-offset:4px; }
        @keyframes draw { to { stroke-dashoffset:0; } }
        @keyframes beat { 25% { transform:scale(1.18); } }
        @keyframes fall { to { transform:translateY(110vh) rotate(360deg); } }
        @keyframes bounce { 50% { transform:translateY(-10px); } }
        @keyframes fly { 50% { transform:translate(14px,-14px) rotate(-8deg); } }
        @keyframes toss { 50% { transform:translateY(-18px) rotate(20deg); } }
        @media (prefers-reduced-motion:reduce) { * { animation:none !important; transition:none !important; } .rings circle { stroke-dashoffset:0; } .fall { display:none; } }
    </style>
</head>
<body>
    <nav>
        @auth
            <a class="btn full" href="{{ route('events.index') }}">Mes événements</a>
        @else
            <a class="btn" href="{{ route('login') }}">Connexion</a>
            @if (Route::has('register'))
                <a class="btn full" href="{{ route('register') }}">Inscription</a>
            @endif
        @endauth
    </nav>

    <header class="hero" @if (file_exists(public_path('images/accueil.jpg'))) style="background-image:linear-gradient(rgba(74,16,42,.75),rgba(74,16,42,.9)),url('{{ asset('images/accueil.jpg') }}')" @endif>
        <svg class="rings" viewBox="0 0 200 130" aria-hidden="true">
            <circle cx="75" cy="75" r="48"/><circle cx="125" cy="75" r="48"/>
            <path d="M100 34C80 20 84 6 93 8c4 1 6 4 7 6 1-2 3-5 7-6 9-2 13 12-7 26z"/>
        </svg>
        <h1>Dites « venez » avec amour</h1>
        <p>Créez une invitation qui s’ouvre comme une vraie enveloppe,<br>et partagez-la sur WhatsApp.</p>
        <a class="btn full" href="{{ route(auth()->check() ? 'events.create' : (Route::has('register') ? 'register' : 'login')) }}">Créer mon invitation</a>
    </header>

    <section>
        <h2>Pour tous vos beaux jours</h2>
        <div class="events">
            <div><svg class="i love" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="14" r="6"/><circle cx="15" cy="14" r="6"/><path d="M9 8L7 5l2-2 2 2z"/></svg>Mariage<br>Deux cœurs, une fête</div>
            <div><svg class="i cake" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V12h16v9zM4 16c3 3 5-3 8 0s5-3 8 0M12 12V8M12 3c-2 2-1 3 0 3s2-1 0-3z"/></svg>Anniversaire<br>Une bougie de plus</div>
            <div><svg class="i dove" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13c5 0 6-2 6-4 0 0 1 3 4 3 0-4 3-8 8-9-1 3-1 5-2 7 0 7-5 11-10 10l-5 1 3-4z"/></svg>Baptême<br>Un jour de grâce</div>
            <div><svg class="i cap" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5zM6 11v5c3 3 9 3 12 0v-5M22 9v6"/></svg>Fête de réussite<br>Le travail a payé</div>
        </div>
    </section>

    <section class="demo">
        <h2>Ouvrez l’enveloppe</h2>
        <button class="env" type="button" aria-label="Ouvrir l’enveloppe" onclick="this.classList.toggle('open')">
            <i class="back"></i><i class="letter">Vous êtes invité(e)</i><i class="front"></i><i class="flap"></i>
        </button>
        <p>Touchez-la : vos invités feront de même.</p>
    </section>

    <section>
        <h2>Comment ça marche</h2>
        <ol class="steps">
            <li>Créez votre événement : titre, date et lieu.</li>
            <li>Envoyez un lien partagé ou un lien personnel à chaque invité.</li>
            <li>Chaque invité ajoute sa photo et reçoit son badge avec QR code.</li>
            <li>À l’entrée, scannez les badges pour accueillir les bonnes personnes.</li>
        </ol>
    </section>

    <footer>Fait avec <svg class="i fill" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21C-6 9 5-2 12 6c7-8 18 3 0 15z"/></svg> pour vos plus belles fêtes. {{ config('app.name') }}</footer>

    <script>
        const hero = document.querySelector('.hero');
        for (let i = 0; i < 18; i++) {
            const h = document.createElement('span');
            h.className = 'fall';
            h.innerHTML = '<svg class="i" viewBox="0 0 24 24"><path d="M12 21C-6 9 5-2 12 6c7-8 18 3 0 15z"/></svg>';
            h.setAttribute('aria-hidden', 'true');
            h.style.cssText = `left:${Math.random() * 96}%;font-size:${14 + Math.random() * 20}px;animation-duration:${7 + Math.random() * 8}s;animation-delay:-${Math.random() * 15}s`;
            hero.appendChild(h);
        }
    </script>

    @guest
        @include('partials.auth-modals')
    @endguest
</body>
</html>
