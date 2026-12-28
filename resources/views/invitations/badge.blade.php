<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon badge</title>
    <style>
        *, *::before, *::after { box-sizing:border-box; }
        body { margin:0; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:1rem; padding:1rem; background:#f7ecef; color:#4a102a; font-family:system-ui,sans-serif; text-align:center; }
        canvas { width:min(640px,100%); height:auto; border-radius:18px; box-shadow:0 14px 36px rgba(74,16,42,.28); animation:rise .8s ease; }
        button { padding:.85rem 1.6rem; border:0; border-radius:99px; background:#4a102a; color:#fff; font:700 1rem system-ui,sans-serif; cursor:pointer; }
        .wait { max-width:420px; padding:2rem 1.5rem; border-radius:18px; background:#fff; }
        @keyframes rise { from { opacity:0; transform:translateY(30px); } }
        @media (prefers-reduced-motion:reduce) { canvas { animation:none; } }
    </style>
</head>
<body>
    @if ($guest->status !== 'confirmed')
        <p class="wait">Votre inscription attend la validation de l’organisateur. Gardez l’adresse de cette page.</p>
    @else
        <canvas id="badge" width="1012" height="638" role="img" aria-label="Badge de {{ $guest->first_name }} {{ $guest->last_name }}"></canvas>
        <button id="download">Télécharger mon badge</button>
        <p>Présentez ce badge à l’entrée.</p>

        <script>
            const canvas = document.getElementById('badge');
            const ctx = canvas.getContext('2d');
            const load = src => new Promise(ok => {
                const img = new Image();
                img.onload = () => ok(img);
                img.onerror = () => ok(null);
                img.src = src;
            });
            const text = (value, x, y, font, color, max) => {
                ctx.font = font;
                ctx.fillStyle = color;
                ctx.fillText(value, x, y, max);
            };
            const field = (label, value, y) => {
                text(label, 360, y, '600 20px system-ui, sans-serif', '#9a6b7c', 380);
                text(value, 360, y + 38, 'bold 32px system-ui, sans-serif', '#2e0819', 380);
            };

            const main = @json($guest->event->mainColor());
            const accent = @json($guest->event->accentColor());
            const onMain = @json($guest->event->inkOn($guest->event->mainColor()));
            const couple = @json(collect($guest->event->photos())->map(fn ($p) => '/storage/'.$p)->all());

            Promise.all([
                load(@json('/storage/'.$guest->photo_path)),
                load(@json($qr)),
                ...couple.map(load),
            ]).then(([photo, qr, ...faces]) => {
                ctx.fillStyle = '#fffaf6';
                ctx.fillRect(0, 0, 1012, 638);

                // En-tête : l'événement et les photos des mariés
                ctx.fillStyle = main;
                ctx.fillRect(0, 0, 1012, 200);
                ctx.fillStyle = accent;
                ctx.fillRect(0, 200, 1012, 8);
                const room = faces.length > 1 ? 640 : (faces.length ? 790 : 930);
                text(@json(mb_strtoupper('Carte d’invitation '.$guest->event->occasion())), 40, 70, 'bold 24px system-ui, sans-serif', onMain, room);
                text(@json($guest->event->honorees()), 40, 140, 'italic bold 48px Georgia, serif', onMain, room);

                faces.filter(Boolean).forEach((img, i, all) => {
                    const x = 910 - (all.length - 1 - i) * 148;
                    const side = Math.min(img.width, img.height);
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(x, 100, 68, 0, Math.PI * 2);
                    ctx.clip();
                    ctx.drawImage(img, (img.width - side) / 2, (img.height - side) / 2, side, side, x - 68, 32, 136, 136);
                    ctx.restore();
                    ctx.beginPath();
                    ctx.arc(x, 100, 68, 0, Math.PI * 2);
                    ctx.strokeStyle = accent;
                    ctx.lineWidth = 5;
                    ctx.stroke();
                });

                // Photo (recadrée en portrait)
                if (photo) {
                    const ratio = 280 / 325;
                    let w = photo.width, h = photo.width / ratio;
                    if (h > photo.height) { h = photo.height; w = h * ratio; }
                    ctx.drawImage(photo, (photo.width - w) / 2, (photo.height - h) / 2, w, h, 40, 230, 280, 325);
                }
                ctx.strokeStyle = accent;
                ctx.lineWidth = 6;
                ctx.strokeRect(40, 230, 280, 325);

                field('NOM', @json(mb_strtoupper($guest->last_name)), 255);
                field('PRÉNOM', @json($guest->first_name), 330);
                field('DATE', @json($guest->event->starts_at->format('d/m/Y à H:i')), 405);
                field('LIEU', @json($guest->event->location), 480);

                // QR code
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(765, 270, 215, 215);
                if (qr) ctx.drawImage(qr, 775, 280, 195, 195);

                // Pied
                ctx.fillStyle = main;
                ctx.fillRect(0, 575, 1012, 63);
                text(@json('N° '.strtoupper(substr($guest->token, 0, 8))), 40, 616, 'bold 24px monospace', onMain, 500);
                ctx.textAlign = 'right';
                text('INVITÉ(E)', 972, 616, 'bold 26px system-ui, sans-serif', onMain, 300);
                ctx.textAlign = 'left';
            });

            document.getElementById('download').onclick = () => {
                const link = document.createElement('a');
                link.download = 'badge.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            };
        </script>
    @endif
</body>
</html>
