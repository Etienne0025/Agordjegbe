<style>
    dialog.auth { margin:auto; width:min(400px,92vw); max-height:92vh; overflow:auto; border:0; border-radius:20px; padding:1.5rem; background:#fff; color:#3b2a32; text-align:left; }
    dialog.auth::backdrop { background:rgba(30,5,18,.55); backdrop-filter:blur(6px); }
    .auth h2 { font:700 1.3rem Nunito,system-ui,sans-serif; margin:0; color:var(--wine); }
    .auth form { display:grid; gap:.9rem; margin-top:1rem; }
    .auth label { display:grid; gap:.3rem; }
    .auth input:not([type=checkbox]):not([type=hidden]) { width:100%; padding:.75rem; border:1px solid #ddcdd3; border-radius:10px; font:inherit; }
    .auth .pass { position:relative; }
    .auth .eye { position:absolute; right:.6rem; bottom:.7rem; border:0; background:none; cursor:pointer; font-size:1.1rem; }
    .auth .row { display:flex; justify-content:space-between; flex-wrap:wrap; gap:.5rem; }
    .auth .send { padding:.85rem; border:0; border-radius:10px; background:var(--wine); color:#fff; font:700 1rem Nunito,system-ui,sans-serif; cursor:pointer; }
    .auth .close { float:right; border:0; background:none; font-size:1.5rem; cursor:pointer; }
    .auth a { color:var(--wine); font-weight:700; }
    .auth p { margin-top:.8rem; }
    .auth .error { color:#b00020; }
</style>

<dialog class="auth" id="login" aria-labelledby="login-title">
    <button type="button" class="close" data-close aria-label="Fermer">×</button>
    <h2 id="login-title">Bon retour</h2>
    <div>Connectez-vous à votre espace</div>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif
    @if (old('modal') === 'login')
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <input type="hidden" name="modal" value="login">
        <label>Adresse e-mail
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </label>
        <label class="pass">Mot de passe
            <input type="password" name="password" autocomplete="current-password" required>
            <button type="button" class="eye" aria-label="Afficher le mot de passe"><svg class="i " viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </label>
        <div class="row">
            <span><input type="checkbox" name="remember" id="remember"> <label for="remember" style="display:inline">Se souvenir de moi</label></span>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
        </div>
        <button class="send">Se connecter</button>
    </form>

    @if (Route::has('register'))
        <p>Pas encore de compte ? <a href="{{ route('register') }}" data-open="register">S’inscrire</a></p>
    @endif
</dialog>

@if (Route::has('register'))
<dialog class="auth" id="register" aria-labelledby="register-title">
    <button type="button" class="close" data-close aria-label="Fermer">×</button>
    <h2 id="register-title">Bienvenue</h2>
    <div>Créez votre compte</div>

    @if (old('modal') === 'register')
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <input type="hidden" name="modal" value="register">
        <label>Nom complet
            <input name="name" value="{{ old('name') }}" autocomplete="name" required>
        </label>
        <label>Adresse e-mail
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </label>
        <label class="pass">Mot de passe
            <input type="password" name="password" autocomplete="new-password" required>
            <button type="button" class="eye" aria-label="Afficher le mot de passe"><svg class="i " viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </label>
        <label class="pass">Confirmer le mot de passe
            <input type="password" name="password_confirmation" autocomplete="new-password" required>
            <button type="button" class="eye" aria-label="Afficher le mot de passe"><svg class="i " viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </label>
        <button class="send">Créer mon compte</button>
    </form>

    <p>Déjà un compte ? <a href="{{ route('login') }}" data-open="login">Se connecter</a></p>
</dialog>
@endif

<script>
    const openModal = id => {
        document.querySelectorAll('dialog.auth[open]').forEach(d => d.close());
        document.getElementById(id)?.showModal();
    };

    // Tous les liens vers connexion / inscription ouvrent la fenêtre
    const targets = { [@json(route('login'))]: 'login' };
    @if (Route::has('register'))
        targets[@json(route('register'))] = 'register';
    @endif

    document.addEventListener('click', e => {
        const link = e.target.closest('a');
        if (link && targets[link.href]) {
            e.preventDefault();
            openModal(targets[link.href]);
        }
        if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
        const eye = e.target.closest('.eye');
        if (eye) {
            e.preventDefault();
            const input = eye.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    });

    // En cas d'erreur, on rouvre la bonne fenêtre
    @if (in_array(old('modal'), ['login', 'register']))
        openModal(@json(old('modal')));
    @elseif (session('status'))
        openModal('login');
    @endif
</script>
