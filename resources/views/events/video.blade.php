<x-panel title="Vidéo de l’invitation">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Great+Vibes&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
    <div style="max-width:380px;margin:auto;display:grid;gap:1rem;text-align:center">
        <a href="{{ route('events.show', $event) }}">← {{ $event->title }}</a>
        <canvas id="video" width="720" height="1280" style="width:100%;border-radius:18px"></canvas>
        <button id="make" style="padding:.9rem;border:0;border-radius:12px;background:#4a102a;color:#fff;font-weight:700;cursor:pointer">Créer la vidéo</button>
        <p id="status" role="status">Gardez cet onglet ouvert pendant la création.</p>
        <a id="get" hidden style="font-weight:700;text-decoration:underline">Télécharger la vidéo</a>
    </div>

    <script>
    (async () => {
        @include('events._story_js')
        draw(6.5);
        // Arrivé depuis « Télécharger la vidéo » : la création démarre aussitôt
        if (new URLSearchParams(location.search).has('auto')) {
            setTimeout(() => document.getElementById('make').click(), 300);
        }

        document.getElementById('make').addEventListener('click', e => {
            const status = document.getElementById('status');
            const type = window.MediaRecorder && ['video/mp4;codecs=avc1', 'video/mp4', 'video/webm'].find(m => MediaRecorder.isTypeSupported(m));
            if (!type) { status.textContent = 'Ce navigateur ne permet pas de créer la vidéo. Essayez avec Chrome.'; return; }

            const recorder = new MediaRecorder(canvas.captureStream(30), { mimeType: type, videoBitsPerSecond: 4000000 });
            const chunks = [];
            recorder.ondataavailable = ev => chunks.push(ev.data);
            recorder.onstop = () => {
                const ext = type.includes('mp4') ? 'mp4' : 'webm';
                const link = document.getElementById('get');
                link.href = URL.createObjectURL(new Blob(chunks, { type }));
                link.download = `${data.file}.${ext}`;
                link.hidden = false;
                link.click(); // le téléchargement démarre tout seul
                status.textContent = `Vidéo prête (${ext.toUpperCase()}).`;
                e.target.disabled = false;
            };
            e.target.disabled = true;
            draw(0);
            recorder.start();
            const start = performance.now();
            const step = now => {
                const t = Math.max(0, (now - start) / 1000);
                draw(Math.min(t, total - .01));
                status.textContent = `Création… ${Math.min(100, Math.round(t / total * 100))} %`;
                if (t < total) requestAnimationFrame(step); else recorder.stop();
            };
            requestAnimationFrame(step);
        });
    })();
    </script>
</x-panel>
