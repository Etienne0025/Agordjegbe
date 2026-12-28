<style>
    .st { max-width:640px; margin:auto; display:grid; gap:1rem; }
    .st-tabs { display:flex; flex-wrap:wrap; gap:.5rem; }
    .st-tabs a { display:inline-flex; align-items:center; gap:.4rem; padding:.6rem 1.1rem; border:1px solid #eddde2; border-radius:99px; background:#fff; font-weight:700; }
    .st-tabs a.on { background:#4a102a; border-color:#4a102a; color:#fff; }
    .st-card { padding:1.5rem; border:1px solid #eddde2; border-radius:18px; background:#fff; animation:st-rise .5s ease; }
    @keyframes st-rise { from { opacity:0; transform:translateY(20px); } }
    @media (prefers-reduced-motion:reduce) { .st-card { animation:none; } }
</style>

<div class="st">
    <nav class="st-tabs" aria-label="Paramètres">
        <a href="{{ route('profile.edit') }}" wire:navigate @class(['on' => request()->routeIs('profile.edit')])><x-ico name="user"/> Profil</a>
        <a href="{{ route('security.edit') }}" wire:navigate @class(['on' => request()->routeIs('security.edit')])><x-ico name="check"/> Sécurité</a>
    </nav>

    <div class="st-card">
        <flux:heading size="lg">{{ $heading ?? '' }}</flux:heading>
        <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>
        <div class="mt-5 w-full">{{ $slot }}</div>
    </div>
</div>
