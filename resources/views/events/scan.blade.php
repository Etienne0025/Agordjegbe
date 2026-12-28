<x-panel title="Scanner les badges">
    <style>
        .sc { max-width:520px; margin:auto; display:grid; gap:1rem; text-align:center; }
        .sc-box { padding:1rem; border:1px solid #eddde2; border-radius:18px; background:#fff; }
        .sc-count b { font-size:2.4rem; color:#4a102a; }
        #reader { overflow:hidden; border-radius:14px; }
        .sc-btn { display:inline-flex; align-items:center; gap:.4rem; margin:.3rem; padding:.8rem 1.2rem; border:0; border-radius:12px; background:#4a102a; color:#fff; font-weight:700; cursor:pointer; }
        .sc-manual { display:flex; flex-wrap:wrap; gap:.5rem; }
        .sc-manual input { flex:1 1 180px; min-width:0; padding:.7rem; border:1px solid #ddcdd3; border-radius:10px; text-transform:uppercase; }
        #result { font-size:1.4rem; font-weight:800; transition:background .3s; }
        #result.ok { background:#dcf5e6; color:#0f6b3a; animation:pop .4s; }
        #result.no { background:#fde4e7; color:#b00020; animation:shake .4s; }
        #face { width:130px; height:130px; margin:0 auto .6rem; border-radius:50%; object-fit:cover; }
        @keyframes pop { from { transform:scale(.85); } }
        @keyframes shake { 25% { transform:translateX(-10px); } 75% { transform:translateX(10px); } }
        @media (prefers-reduced-motion:reduce) { #result { animation:none !important; } }
    </style>

    <div class="sc">
        <a href="{{ route('events.show', $event) }}">← {{ $event->title }}</a>

        <div class="sc-box sc-count">Entrées<br><b><span id="entered">{{ $entered }}</span> / <span id="expected">{{ $expected }}</span></b></div>

        <div class="sc-box" id="result" role="status">
            <img id="face" alt="" hidden>
            <span id="message">Présentez un badge</span>
        </div>

        <div class="sc-box">
            <div id="reader"></div>
            <button type="button" class="sc-btn" id="camera"><x-ico name="scan"/> Démarrer la caméra</button>
            <label class="sc-btn">Scanner une image
                <input type="file" id="file" accept="image/*" hidden>
            </label>
        </div>

        <form class="sc-box sc-manual" id="manual">
            <input id="code" placeholder="N° du badge (8 caractères)" aria-label="Numéro du badge" minlength="8" required>
            <button class="sc-btn">Vérifier</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
    <script>
        const el = id => document.getElementById(id);
        let busy = false;

        const show = data => {
            el('result').className = 'sc-box ' + (data.ok ? 'ok' : 'no');
            el('message').textContent = data.message;
            el('face').hidden = !data.photo;
            if (data.photo) el('face').src = data.photo;
            if (data.entered !== undefined) {
                el('entered').textContent = data.entered;
                el('expected').textContent = data.expected;
            }
            navigator.vibrate?.(data.ok ? 150 : [100, 80, 100]);
        };

        const check = async token => {
            if (busy) return;
            busy = true;
            try {
                const res = await fetch(@json(route('events.checkin', $event)), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: JSON.stringify({ token: token.trim() }),
                });
                if (!res.ok) throw new Error();
                show(await res.json());
            } catch (e) {
                show({ ok: false, message: 'Code invalide ou erreur, réessayez' });
            }
            setTimeout(() => busy = false, 2500);
        };

        const reader = new Html5Qrcode('reader');

        el('camera').addEventListener('click', async () => {
            try {
                await reader.start({ facingMode: 'environment' }, { fps: 10, qrbox: 230 }, check);
                el('camera').hidden = true;
            } catch (e) {
                show({ ok: false, message: 'Caméra inaccessible. Autorisez-la dans le navigateur.' });
            }
        });

        el('file').addEventListener('change', async e => {
            if (!e.target.files[0]) return;
            try {
                if (reader.isScanning) await reader.stop();
                el('camera').hidden = false;
                check(await reader.scanFile(e.target.files[0], false));
            } catch (err) {
                show({ ok: false, message: 'Aucun QR code trouvé dans l’image' });
            }
            e.target.value = '';
        });

        el('manual').addEventListener('submit', e => {
            e.preventDefault();
            check(el('code').value);
        });
    </script>
</x-panel>
