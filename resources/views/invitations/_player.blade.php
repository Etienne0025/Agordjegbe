@php $data = \App\Http\Controllers\VideoController::data($event) + ['guest' => $guest?->first_name]; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }}</title>
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="Vous avez reçu une invitation. Touchez pour l’ouvrir.">
    <meta property="og:image" content="{{ asset('images/envelope.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Great+Vibes&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; }
        html, body { height:100%; overflow:hidden; background:#1b1712; font-family:system-ui,sans-serif; text-align:center; }
        body { display:flex; align-items:center; justify-content:center; }
        canvas { display:block; width:min(100vw, 56.25dvh); height:min(100dvh, 177.78vw); cursor:pointer; }
        #bar { position:fixed; top:0; left:0; height:4px; width:0; background:#c2a05a; }
        #actions { position:fixed; inset:auto 0 0; display:flex; justify-content:center; gap:.6rem; padding:1rem; }
        button, .btn { padding:.85rem 1.3rem; border:0; border-radius:99px; background:#8e1b3a; color:#fff; font:700 1rem system-ui,sans-serif; cursor:pointer; text-decoration:none; }
        .light { background:#fff; color:#3b2a18; }
        [hidden] { display:none !important; }
        dialog { margin:auto; width:min(420px,92vw); max-height:90dvh; overflow:auto; padding:1.3rem; border:0; border-radius:20px; color:#3b2a18; }
        dialog::backdrop { background:rgba(0,0,0,.6); }
        dialog form { display:grid; gap:.8rem; margin-top:1rem; }
        dialog input { width:100%; padding:.75rem; border:1px solid #ddcdb0; border-radius:10px; font:inherit; }
        dialog a { display:block; margin-top:.5rem; color:#8e1b3a; font-weight:700; }
        .error { color:#b00020; }
    </style>
</head>
<body>
    <div id="bar"></div>
    <canvas id="video" width="720" height="1280" role="img" aria-label="Invitation : {{ $event->title }}. Touchez pour l’ouvrir."></canvas>

    <div id="actions" hidden>
        <button type="button" id="answer">Je confirme ma présence</button>
        <button type="button" class="light" id="again">Revoir</button>
    </div>

    <dialog id="dialog">
        <button type="button" class="light" id="close">Fermer</button>
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
            @unless ($guest)
                <input name="last_name" value="{{ old('last_name') }}" placeholder="Nom" aria-label="Nom" required>
                <input name="first_name" value="{{ old('first_name') }}" placeholder="Prénom" aria-label="Prénom" required>
            @endunless
            <label>Votre photo pour le badge
                <input type="file" name="photo" id="photo" accept="image/*" required>
            </label>
            <button>Envoyer ma réponse</button>
        </form>
        @foreach ($data['ceremonies'] as $ceremony)
            @if ($ceremony['place'])
                <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($ceremony['place']) }}">Itinéraire : {{ $ceremony['title'] }}</a>
            @endif
        @endforeach
    </dialog>

    <script>
    (async () => {
        @include('events._story_js')

        const el = id => document.getElementById(id);
        let time = 0, playing = false, last = 0;
        const paint = now => {
            const delta = last ? Math.min((now - last) / 1000, .1) : 0;
            last = now;
            if (playing) {
                time = Math.min(time + delta, total - .01);
                draw(time);
                if (time >= total - .02) { playing = false; el('actions').hidden = false; }
            } else if (time === 0) {
                draw((now / 1000) % 1.5); // l'enveloppe attend, le sceau bat
            }
            el('bar').style.width = (time / total * 100) + '%';
            requestAnimationFrame(paint);
        };
        const play = () => { time = 1.7; playing = true; el('actions').hidden = true; };
        requestAnimationFrame(paint);

        // Premier toucher : ouvrir. Ensuite : passer à l'écran suivant.
        canvas.addEventListener('click', () => {
            if (time === 0) return play();
            if (!playing) return;
            let end = 0;
            for (const [length] of scenes) { end += length; if (end > time + .05) break; }
            time = Math.min(end, total - .01);
        });
        el('again').addEventListener('click', play);
        el('answer').addEventListener('click', () => el('dialog').showModal());
        el('close').addEventListener('click', () => el('dialog').close());

        // Les photos de téléphone dépassent souvent 2 Mo : on les réduit
        el('photo').addEventListener('change', async e => {
            if (!e.target.files[0]) return;
            try {
                const bmp = await createImageBitmap(e.target.files[0]);
                const scale = Math.min(1, 1000 / Math.max(bmp.width, bmp.height));
                const small = document.createElement('canvas');
                small.width = bmp.width * scale;
                small.height = bmp.height * scale;
                small.getContext('2d').drawImage(bmp, 0, 0, small.width, small.height);
                const blob = await new Promise(ok => small.toBlob(ok, 'image/jpeg', .85));
                const files = new DataTransfer();
                files.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
                e.target.files = files.files;
            } catch (error) {
                // On garde la photo d'origine
            }
        });

        @if ($errors->any())
            time = total - .01;
            draw(time);
            el('actions').hidden = false;
            el('dialog').showModal();
        @endif
    })();
    </script>
</body>
</html>
