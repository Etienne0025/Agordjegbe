@props(['title' => null])
<!DOCTYPE html>
<html lang="fr">
<head>
    @include('partials.head')
    <script>
        document.documentElement.classList.remove('dark');
        document.addEventListener('livewire:navigated', () => {
            if (document.body.classList.contains('panel')) document.documentElement.classList.remove('dark');
        });
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --color-accent:#4a102a; --color-accent-content:#4a102a; --color-accent-foreground:#fff; }
        /* Base : la mise en page reste correcte même sans app.css */
        *, *::before, *::after { box-sizing:border-box; }
        body.panel { font-family:Nunito,'Segoe UI',system-ui,sans-serif; line-height:1.5; }
        body.panel h1, body.panel h2, body.panel p { margin-top:0; margin-bottom:.4rem; }
        :where(a) { color:inherit; text-decoration:none; }
        body.panel input, body.panel select, body.panel button { font:inherit; }
        body.panel { margin:0; background:#faf5f6; color:#3b2a32; }
        .ico { flex:none; display:inline-block; vertical-align:middle; }
        .side { position:fixed; inset:0 auto 0 0; z-index:20; width:240px; display:flex; flex-direction:column; gap:.3rem; padding:1.2rem .8rem; background:#4a102a; color:#fff; transition:transform .25s; }
        .side .brand { overflow-wrap:anywhere; padding:0 .8rem 1.2rem; font-size:1.3rem; font-weight:700; color:#e3b355; }
        .side a, .side button.item { display:flex; align-items:center; gap:.7rem; width:100%; padding:.7rem .8rem; border:0; border-radius:10px; background:none; color:#fff; font:inherit; cursor:pointer; }
        .side a:hover, .side button.item:hover, .side a.on { background:rgba(255,255,255,.14); }
        .side form { margin-top:auto; }
        .top { position:sticky; top:0; z-index:10; display:flex; align-items:center; gap:.8rem; margin-left:240px; padding:.9rem 1.2rem; background:#fff; border-bottom:1px solid #eddde2; }
        .top h1 { flex:1; margin:0; font-size:1.2rem; font-weight:700; }
        .top .who { display:flex; align-items:center; gap:.5rem; }
        .burger { display:none; border:0; background:none; cursor:pointer; }
        .content { margin-left:240px; padding:1.5rem; }
        .content input:not([type=checkbox]), .content select { background:#fff; }
        @media (max-width:800px) {
            .side { transform:translateX(-100%); }
            .side.open { transform:none; }
            .top, .content { margin-left:0; }
            .burger { display:block; }
        }
    </style>
</head>
<body class="panel antialiased">
    <aside class="side" id="side">
        <div class="brand">{{ config('app.name') }}</div>
        <a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])><x-ico name="home"/> Tableau de bord</a>
        <a href="{{ route('events.index') }}" @class(['on' => request()->routeIs('events.index', 'events.show')])><x-ico name="calendar"/> Mes événements</a>
        <a href="{{ route('events.create') }}" @class(['on' => request()->routeIs('events.create')])><x-ico name="plus"/> Nouvel événement</a>
        <a href="{{ route('profile.edit') }}" @class(['on' => request()->routeIs('profile.edit', 'security.edit')])><x-ico name="user"/> Mon profil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="item"><x-ico name="logout"/> Déconnexion</button>
        </form>
    </aside>

    <header class="top">
        <button type="button" class="burger" aria-label="Menu" onclick="document.getElementById('side').classList.toggle('open')"><x-ico name="menu"/></button>
        <h1>{{ $title }}</h1>
        <span class="who"><x-ico name="user"/> {{ auth()->user()->name }}</span>
    </header>

    <main class="content">{{ $slot }}</main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
