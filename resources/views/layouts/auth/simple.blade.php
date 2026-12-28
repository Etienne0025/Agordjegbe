<!DOCTYPE html>
<html lang="fr">
    <head>
        @include('partials.head')
        <style>
            :root { --color-accent: #8a611f; --color-accent-content: #8a611f; --color-accent-foreground: #ffffff; }
            body.auth-page { background: #f3ead9; color: #5a4420; }
            .auth-card { background: #fffdf8; border: 1px solid #e6d3ac; border-radius: 16px; box-shadow: 0 10px 30px rgba(90,68,32,.12); }
        </style>
        <script>
            // Ces pages restent en mode clair
            document.documentElement.classList.remove('dark');
            document.addEventListener('livewire:navigated', () => {
                if (document.body.classList.contains('auth-page')) document.documentElement.classList.remove('dark');
            });
        </script>
    </head>
    <body class="auth-page min-h-screen antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center p-4">
            <div class="auth-card flex w-full max-w-sm flex-col gap-6 p-6">
                {{ $slot }}
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
