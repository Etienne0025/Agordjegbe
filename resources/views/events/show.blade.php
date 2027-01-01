<x-panel title="Invités">
    <style>
        .sh { display:grid; gap:1.2rem; }
        .sh-hero { padding:1.5rem; border-radius:20px; background:linear-gradient(120deg,#4a102a,#7d2448); color:#fff; }
        .sh-hero h2 { font-size:1.6rem; font-weight:800; overflow-wrap:anywhere; }
        .sh-actions { display:flex; flex-wrap:wrap; gap:.5rem; margin-top:1rem; }
        .sh-actions form { margin:0; }
        .sh-btn { display:inline-flex; align-items:center; gap:.35rem; padding:.55rem 1rem; border:1px solid #e3b355; border-radius:10px; background:transparent; color:inherit; cursor:pointer; }
        .sh-btn.gold { background:#e3b355; color:#4a102a; font-weight:700; }
        .sh-btn.danger { border-color:#f2a7b5; }
        .sh-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(130px,1fr)); gap:.8rem; }
        .sh-box { padding:1rem; border:1px solid #eddde2; border-radius:16px; background:#fff; }
        .sh-box b { display:block; font-size:1.8rem; }
        .sh-add { display:flex; flex-wrap:wrap; gap:.6rem; }
        .sh input:not([type=hidden]) { flex:1 1 180px; min-width:0; padding:.7rem .9rem; border:1px solid #ddcdd3; border-radius:10px; background:#fff; }
        .sh-add button { padding:.7rem 1.2rem; border:0; border-radius:10px; background:#4a102a; color:#fff; font-weight:700; cursor:pointer; }
        .sh-guest { display:flex; flex-wrap:wrap; align-items:center; gap:.8rem; margin-bottom:.6rem; animation:rise .5s ease backwards; }
        .sh-guest[hidden] { display:none; }
        .sh-avatar { width:56px; height:56px; flex:none; border-radius:50%; object-fit:cover; display:grid; place-items:center; background:#fbeef2; color:#7d2448; font-weight:800; }
        .sh-name { flex:1 1 160px; overflow-wrap:anywhere; }
        .sh-tag { display:inline-block; padding:.1rem .7rem; border-radius:99px; font-size:.85rem; font-weight:700; }
        .invited { background:#e8eefc; color:#26498f; }
        .pending { background:#fdf0d5; color:#8a5a00; }
        .confirmed { background:#e0f4e8; color:#0f6b3a; }
        .sh-guest .sh-actions { margin:0; }
        .sh-guest .danger { border-color:#e5a3ab; color:#b00020; }
        @media (max-width:520px) { .sh-guest .sh-actions { width:100%; } .sh-hero { padding:1rem; } }
        @keyframes rise { from { opacity:0; transform:translateY(16px); } }
        @media (prefers-reduced-motion:reduce) { .sh-guest { animation:none; } }
    </style>

    <div class="sh">
        <a href="{{ route('events.index') }}">← Mes événements</a>

        <div class="sh-hero">
            <h2>{{ $event->title }}</h2>
            <p><x-ico name="calendar"/> {{ $event->starts_at->format('d/m/Y à H:i') }} · {{ $event->location }}</p>
            <div class="sh-actions">
                <a class="sh-btn gold" href="{{ route('events.scan', $event) }}"><x-ico name="scan"/> Scanner</a>
                @if ($event->link_mode === 'shared')
                    <button type="button" class="sh-btn" data-copy="{{ route('invitations.shared', $event) }}">Copier le lien</button>
                    <a class="sh-btn" target="_blank" href="{{ route('invitations.shared', $event) }}">Voir l’invitation</a>
                @endif
                <a class="sh-btn" href="{{ route('events.video', $event) }}">Vidéo</a>
                <a class="sh-btn" href="{{ route('events.edit', $event) }}">Modifier</a>
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Supprimer cet événement et tous ses invités ?')">
                    @csrf
                    @method('DELETE')
                    <button class="sh-btn danger">Supprimer</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <p class="text-green-600">{{ session('success') }}</p>
        @endif
        @foreach ($errors->all() as $error)
            <p class="text-red-600">{{ $error }}</p>
        @endforeach

        <div class="sh-stats">
            <div class="sh-box"><x-ico name="users"/> Total<b>{{ $guests->count() }}@if ($event->max_guests) / {{ $event->max_guests }}@endif</b></div>
            <div class="sh-box"><x-ico name="check"/> Confirmés<b>{{ $guests->where('status', 'confirmed')->count() }}</b></div>
            <div class="sh-box"><x-ico name="clock"/> À valider<b>{{ $guests->where('status', 'pending')->count() }}</b></div>
            <div class="sh-box"><x-ico name="scan"/> Entrés<b>{{ $guests->whereNotNull('checked_in_at')->count() }}</b></div>
        </div>

        @if ($event->link_mode === 'personal')
            <form method="POST" action="{{ route('guests.add', $event) }}" class="sh-add sh-box">
                @csrf
                <input name="last_name" placeholder="Nom" aria-label="Nom" required>
                <input name="first_name" placeholder="Prénom" aria-label="Prénom" required>
                <button><x-ico name="plus"/> Ajouter</button>
            </form>
        @endif

        <input type="search" id="search" placeholder="Rechercher un invité" aria-label="Rechercher un invité">

        <div>
            @forelse ($guests as $guest)
                <div class="sh-guest sh-box" data-name="{{ mb_strtolower($guest->first_name.' '.$guest->last_name) }}" style="animation-delay:{{ min($loop->index, 10) * 0.06 }}s">
                    @if ($guest->photo_path)
                        <img class="sh-avatar" src="{{ asset('storage/'.$guest->photo_path) }}" alt="">
                    @else
                        <span class="sh-avatar">{{ mb_strtoupper(mb_substr($guest->first_name, 0, 1).mb_substr($guest->last_name, 0, 1)) }}</span>
                    @endif

                    <div class="sh-name">
                        <strong>{{ $guest->first_name }} {{ $guest->last_name }}</strong><br>
                        <span class="sh-tag {{ $guest->status }}">{{ ['invited' => 'Invité', 'pending' => 'En attente', 'confirmed' => 'Confirmé'][$guest->status] ?? $guest->status }}</span>
                        @if ($guest->checked_in_at)
                            <span class="sh-tag confirmed">Entré</span>
                        @endif
                    </div>

                    <div class="sh-actions">
                        @if ($guest->status === 'invited')
                            <a class="sh-btn" target="_blank" href="https://wa.me/?text={{ urlencode('Bonjour '.$guest->first_name.', voici votre invitation : '.route('invitations.personal', $guest)) }}">WhatsApp</a>
                            <button type="button" class="sh-btn" data-copy="{{ route('invitations.personal', $guest) }}">Copier le lien</button>
                        @endif
                        @if ($guest->status === 'pending')
                            <form method="POST" action="{{ route('guests.approve', [$event, $guest]) }}">
                                @csrf
                                @method('PATCH')
                                <button class="sh-btn gold">Valider</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('guests.destroy', [$event, $guest]) }}" onsubmit="return confirm('Supprimer cet invité ?')">
                            @csrf
                            @method('DELETE')
                            <button class="sh-btn danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="sh-box" style="text-align:center">Aucun invité pour le moment.</div>
            @endforelse
        </div>
    </div>

    <script>
        document.getElementById('search').addEventListener('input', e => {
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('.sh-guest').forEach(g => g.hidden = !g.dataset.name.includes(q));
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
