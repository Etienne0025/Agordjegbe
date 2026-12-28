<x-layouts::auth title="Connexion">
    <div class="flex flex-col gap-6">
        <x-auth-header title="Connexion" description="Accédez à vos événements et à vos invités" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify
            label="Se connecter avec une clé d'accès"
            loading-label="Connexion..."
            separator="Ou avec votre e-mail"
        />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                label="Adresse e-mail"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="vous@exemple.com"
            />

            <div class="flex flex-col gap-2">
                <flux:input
                    name="password"
                    label="Mot de passe"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Votre mot de passe"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="self-end text-sm" :href="route('password.request')" wire:navigate>
                        Mot de passe oublié ?
                    </flux:link>
                @endif
            </div>

            <flux:checkbox name="remember" label="Se souvenir de moi" :checked="old('remember')" />

            <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                Se connecter
            </flux:button>
        </form>

        @if (Route::has('register'))
            <div class="text-center text-sm">
                Pas encore de compte ?
                <flux:link :href="route('register')" wire:navigate>Créer un compte</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
