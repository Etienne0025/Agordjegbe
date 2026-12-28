<x-panel title="Tableau de bord">
    <style>
        .db { display:grid; gap:1.5rem; }
        .db-hero { position:relative; overflow:hidden; padding:2rem 1.5rem; border-radius:20px; background:linear-gradient(120deg,#4a102a,#7d2448,#4a102a); background-size:220% 100%; color:#fff; animation:shine 9s ease-in-out infinite alternate; }
        .db-hero h2 { margin:0 0 1rem; font-size:1.7rem; font-weight:700; }
        .db-rings { position:absolute; right:1.5rem; top:50%; width:150px; margin-top:-50px; fill:none; stroke:#e3b355; stroke-width:5; opacity:.8; animation:float 4s ease-in-out infinite; }
        .db-rings circle { stroke-dasharray:252; animation:draw 2s ease both; }
        @media (max-width:640px) { .db-rings { display:none; } }
        .db-btn { display:inline-flex; align-items:center; gap:.4rem; margin:0 .5rem .5rem 0; padding:.6rem 1.2rem; border-radius:99px; border:2px solid #e3b355; color:#fff; font-weight:700; transition:transform .2s; }
        .db-btn.full { background:#e3b355; color:#4a102a; }
        .db-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:1rem; }
        .db-card, .db-event { background:#fff; border:1px solid #eddde2; border-radius:16px; animation:rise .6s ease backwards; transition:transform .2s, box-shadow .2s; }
        .db-card { padding:1.2rem; }
        .db-card .ico { width:42px; height:42px; padding:9px; border-radius:12px; background:#fbeef2; color:#7d2448; }
        .db-card b { display:block; font-size:2.2rem; }
        .db-card:hover, .db-event:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(74,16,42,.14); }
        .db-btn:hover { transform:translateY(-2px); }
        .db-event { display:flex; justify-content:space-between; flex-wrap:wrap; gap:.5rem; padding:1rem; margin-bottom:.6rem; }
        .db-empty { padding:2rem; border:2px dashed #e3b355; border-radius:16px; background:#fff; text-align:center; animation:rise .6s .5s ease backwards; }
        .db-empty > .ico { width:48px; height:48px; color:#7d2448; }
        @keyframes rise { from { opacity:0; transform:translateY(24px); } }
        @keyframes shine { to { background-position:100% 0; } }
        @keyframes float { 50% { transform:translateY(-10px); } }
        @keyframes draw { from { stroke-dashoffset:252; } }
        @media (prefers-reduced-motion:reduce) { .db * { animation:none !important; transition:none !important; } .db-hero { animation:none; } }
    </style>

    @php($icons = ['Événements' => 'calendar', 'Invités' => 'users', 'Confirmés' => 'check', 'À valider' => 'clock'])

    <div class="db">
        <div class="db-hero">
            <svg class="db-rings" viewBox="0 0 150 100" aria-hidden="true"><circle cx="55" cy="50" r="40"/><circle cx="95" cy="50" r="40"/></svg>
            <h2>Bonjour {{ auth()->user()->name }}</h2>
            <a class="db-btn full" href="{{ route('events.create') }}"><x-ico name="plus"/> Nouvel événement</a>
            <a class="db-btn" href="{{ route('events.index') }}"><x-ico name="calendar"/> Mes événements</a>
        </div>

        <div class="db-stats">
            @foreach ($stats as [, $label, $value])
                <div class="db-card" style="animation-delay:{{ $loop->index * 0.12 }}s">
                    <x-ico :name="$icons[$label]"/>
                    <b data-count="{{ $value }}">{{ $value }}</b>
                    {{ $label }}
                </div>
            @endforeach
        </div>

        <div>
            <h2 class="mb-3 text-lg font-semibold">Prochains événements</h2>
            @forelse ($upcoming as $event)
                <a class="db-event" style="animation-delay:{{ 0.4 + $loop->index * 0.1 }}s" href="{{ route('events.show', $event) }}">
                    <span><strong>{{ $event->title }}</strong><br>{{ $event->starts_at->format('d/m/Y à H:i') }} · {{ $event->location }}</span>
                    <span><x-ico name="users"/> {{ $event->guests_count }} invité(s)</span>
                </a>
            @empty
                <div class="db-empty">
                    <x-ico name="calendar"/>
                    <p>Aucun événement à venir.</p>
                    <a class="db-btn full" href="{{ route('events.create') }}"><x-ico name="plus"/> Créer mon premier événement</a>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        // Les chiffres montent de 0 jusqu'à leur valeur
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('[data-count]').forEach(el => {
                const end = Number(el.dataset.count);
                const start = performance.now();
                const step = now => {
                    const p = Math.min((now - start) / 1000, 1);
                    el.textContent = Math.round(end * p);
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        }
    </script>
</x-panel>
