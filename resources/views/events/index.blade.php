<x-panel title="Mes événements">
    <style>
        .ml { display:grid; gap:1.2rem; }
        .ml-bar { display:flex; flex-wrap:wrap; gap:.8rem; justify-content:space-between; }
        .ml-new { display:inline-flex; align-items:center; gap:.4rem; padding:.7rem 1.2rem; border-radius:99px; background:#4a102a; color:#fff; font-weight:700; }
        .ml-search { padding:.7rem 1rem; border:1px solid #ddcdd3; border-radius:99px; min-width:240px; }
        .ml-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1rem; }
        .ml-card { overflow:hidden; border:1px solid #eddde2; border-radius:18px; background:#fff; animation:rise .6s ease backwards; transition:transform .2s, box-shadow .2s; }
        .ml-card[hidden] { display:none; }
        .ml-card:hover { transform:translateY(-4px); box-shadow:0 12px 26px rgba(74,16,42,.15); }
        .ml-head { padding:1rem; background:linear-gradient(120deg,#4a102a,#7d2448); color:#fff; }
        .ml-head h2 { font-weight:700; font-size:1.15rem; }
        .ml-head small { color:#f2cf85; text-transform:capitalize; }
        .ml-body { display:grid; gap:.5rem; padding:1rem; }
        .ml-actions { display:flex; flex-wrap:wrap; gap:.5rem; margin-top:.5rem; }
        .ml-actions a, .ml-actions button { display:inline-flex; align-items:center; gap:.3rem; padding:.45rem .8rem; border:1px solid #e3b355; border-radius:10px; background:#fff; cursor:pointer; }
        .ml-actions a:hover, .ml-actions button:hover { background:#fbf1dc; }
        .ml-empty { grid-column:1/-1; padding:3rem 1rem; border:2px dashed #e3b355; border-radius:18px; background:#fff; text-align:center; }
        .ml-empty > .ico { width:56px; height:56px; color:#7d2448; }
        .ml-empty p { margin:.8rem 0 1.2rem; }
        @keyframes rise { from { opacity:0; transform:translateY(24px); } }
        @media (prefers-reduced-motion:reduce) { .ml-card { animation:none; transition:none; } }
    </style>

    <div class="ml">
        @if (session('success'))
            <p class="text-green-600">{{ session('success') }}</p>
        @endif

        <div class="ml-bar">
            <a href="{{ route('events.create') }}" class="ml-new"><x-ico name="plus"/> Nouvel événement</a>
            <input type="search" class="ml-search" id="search" placeholder="Rechercher un événement" aria-label="Rechercher un événement">
        </div>

        <div class="ml-grid">
            @forelse ($events as $event)
                <article class="ml-card" style="animation-delay:{{ $loop->index * 0.08 }}s">
                    <div class="ml-head">
                        <small>{{ ['bapteme' => 'Baptême', 'deuil' => 'Obsèques'][$event->type] ?? $event->type }}</small>
                        <h2>{{ $event->title }}</h2>
                    </div>
                    <div class="ml-body">
                        <p><x-ico name="calendar"/> {{ $event->starts_at->format('d/m/Y à H:i') }}</p>
                        <p>{{ $event->location }}</p>
                        <p><x-ico name="clock"/>
                            @if ($event->starts_at->isPast())
                                Terminé
                            @elseif ($event->starts_at->isToday())
                                C’est aujourd’hui
                            @else
                                Dans {{ (int) today()->diffInDays($event->starts_at->copy()->startOfDay()) }} jour(s)
                            @endif
                        </p>

                        <div class="ml-actions">
                            <a href="{{ route('events.show', $event) }}"><x-ico name="users"/> Invités ({{ $event->guests_count }})</a>
                            <a href="{{ route('events.scan', $event) }}"><x-ico name="scan"/> Scanner</a>
                            <a href="{{ route('events.video', [$event, 'auto' => 1]) }}">Télécharger la vidéo</a>
                            <a href="{{ route('events.edit', $event) }}">Modifier</a>
                            @if ($event->link_mode === 'shared')
                                <a target="_blank" href="{{ route('invitations.shared', $event) }}">Voir l’invitation</a>
                                <button type="button" data-copy="{{ route('invitations.shared', $event) }}">Copier le lien</button>
                                <a target="_blank" href="https://wa.me/?text={{ urlencode('Vous êtes invité(e) : '.route('invitations.shared', $event)) }}">WhatsApp</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="ml-empty">
                    <x-ico name="calendar"/>
                    <p>Aucun événement pour le moment.</p>
                    <a href="{{ route('events.create') }}" class="ml-new"><x-ico name="plus"/> Créer mon premier événement</a>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.getElementById('search').addEventListener('input', e => {
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('.ml-card').forEach(c => c.hidden = !c.textContent.toLowerCase().includes(q));
        });

        document.querySelectorAll('[data-copy]').forEach(b => b.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(b.dataset.copy);
                b.textContent = 'Lien copié';
            } catch (e) {
                prompt('Copiez ce lien :', b.dataset.copy);
            }
        }));
    </script>
</x-panel>
