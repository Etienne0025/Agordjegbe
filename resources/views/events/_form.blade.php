@php
    $event = $event ?? null;
    $type = old('type', $event->type ?? 'mariage');
    $mode = old('link_mode', 'shared');
@endphp
<style>
    .ev { max-width:720px; margin:auto; display:grid; gap:1.2rem; }
    .ev fieldset { min-width:0; margin:0; padding:1.2rem; border:1px solid #eddde2; border-radius:16px; background:#fff; }
    .ev legend { float:left; width:100%; margin-bottom:1rem; font-weight:700; color:#4a102a; }
    .ev .grid2 { clear:both; display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1rem; }
    .ev .full { grid-column:1/-1; }
    .ev label.f { display:grid; gap:.3rem; font-weight:600; }
    .ev input:not([type=radio]):not([type=checkbox]) { width:100%; padding:.75rem; border:1px solid #ddcdd3; border-radius:10px; font-weight:400; }
    .ev textarea { width:100%; padding:.75rem; border:1px solid #ddcdd3; border-radius:10px; font:inherit; font-weight:400; }
    .ev input:focus { outline:2px solid #e3b355; }
    .ev .choices { clear:both; display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:.7rem; }
    .ev .choice { display:block; padding:.8rem; border:2px solid #eddde2; border-radius:12px; text-align:center; cursor:pointer; font-weight:700; }
    .ev .choice small { display:block; font-weight:400; }
    .ev .choice:has(input:checked) { border-color:#4a102a; background:#fbeef2; }
    .ev .choice input { accent-color:#4a102a; }
    .ev .errors { padding:1rem; border-radius:12px; background:#fdecee; color:#b00020; }
    .ev .send { padding:.9rem; border:0; border-radius:12px; background:#4a102a; color:#fff; font-weight:700; cursor:pointer; }
</style>

@if ($errors->any())
    <ul class="errors">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<fieldset>
    <legend><x-ico name="calendar"/> Quel événement ?</legend>
    <div class="choices">
        @foreach (['mariage' => 'Mariage', 'anniversaire' => 'Anniversaire', 'bapteme' => 'Baptême', 'deuil' => 'Obsèques', 'autre' => 'Autre'] as $value => $label)
            <label class="choice"><input type="radio" name="type" value="{{ $value }}" @checked($type === $value)> {{ $label }}</label>
        @endforeach
    </div>
</fieldset>

<fieldset>
    <legend><x-ico name="clock"/> Les détails</legend>
    <div class="grid2">
        <label class="f full">Titre
            <input name="title" value="{{ old('title', $event?->title) }}" placeholder="Mariage d’Aïcha et Romaric" required>
        </label>
        <label class="f">Date et heure
            <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}" required>
        </label>
        <label class="f">Lieu
            <input name="location" value="{{ old('location', $event?->location) }}" placeholder="Salle, quartier, ville" required>
        </label>
    </div>
</fieldset>

<fieldset>
    <legend><x-ico name="user"/> Présentation</legend>
    <div class="grid2">
        @foreach ([1, 2] as $n)
            <div data-person="{{ $n }}" style="display:grid; gap:.6rem">
                <label class="f"><span data-role="{{ $n }}">Nom de la personne fêtée</span>
                    <input name="person{{ $n }}_name" value="{{ old('person'.$n.'_name', $event?->{'person'.$n.'_name'}) }}">
                </label>
                <label class="f">Familles
                    <input name="person{{ $n }}_family" value="{{ old('person'.$n.'_family', $event?->{'person'.$n.'_family'}) }}" placeholder="Familles … & …">
                </label>
                <label class="f">Photo
                    <input type="file" name="person{{ $n }}_photo" accept="image/*">
                </label>
                @if ($event?->{'person'.$n.'_photo'})
                    <img src="{{ asset('storage/'.$event->{'person'.$n.'_photo'}) }}" alt="" style="width:80px;height:80px;border-radius:50%;object-fit:cover">
                @endif
            </div>
        @endforeach
        <label class="f" id="age-field">Âge fêté (facultatif)
            <input type="number" name="age" min="1" max="130" value="{{ old('age', $event?->age) }}">
        </label>
        <label class="f full">Quelques mots (histoire, message)
            <textarea name="story" rows="3">{{ old('story', $event?->story) }}</textarea>
        </label>
        <label class="f full">Programme (une ligne par moment)
            <textarea name="program" rows="4" placeholder="10h : Mariage civil à la mairie&#10;13h : Bénédiction&#10;19h : Soirée">{{ old('program', $event?->program) }}</textarea>
        </label>
        <label class="f full">Tenue souhaitée
            <input name="dress_code" value="{{ old('dress_code', $event?->dress_code) }}" placeholder="Vert émeraude et or">
        </label>
    </div>
</fieldset>

<fieldset>
    <legend><x-ico name="calendar"/> Cérémonies (dot, mairie, église, réception)</legend>
    @php($ceremonies = old('ceremonies', $event?->ceremonies ?? []))
    <div style="clear:both; display:grid; gap:1rem">
        <datalist id="ceremony-types">
            @foreach (['Remise de dot', 'Mariage civil', 'Bénédiction nuptiale', 'Réception', 'Messe de baptême', 'Fête d’anniversaire', 'Veillée de prières', 'Levée de corps', 'Messe d’enterrement', 'Inhumation'] as $choice)
                <option value="{{ $choice }}"></option>
            @endforeach
        </datalist>
        @for ($i = 0; $i < 6; $i++)
            <div class="grid2">
                <label class="f">Cérémonie {{ $i + 1 }}
                    <input name="ceremonies[{{ $i }}][title]" list="ceremony-types" value="{{ $ceremonies[$i]['title'] ?? '' }}" placeholder="Choisir ou écrire">
                </label>
                <label class="f">Date et heure
                    <input type="datetime-local" name="ceremonies[{{ $i }}][date]" value="{{ $ceremonies[$i]['date'] ?? '' }}">
                </label>
                <label class="f full">Adresse et repères
                    <input name="ceremonies[{{ $i }}][place]" value="{{ $ceremonies[$i]['place'] ?? '' }}">
                </label>
            </div>
        @endfor
        <label class="f">Numéros à contacter (séparés par des virgules)
            <input name="contacts" value="{{ old('contacts', $event?->contacts) }}">
        </label>
    </div>
</fieldset>

<fieldset>
    <legend>Grande photo (pour la vidéo)</legend>
    <label class="f" style="clear:both">Photo en hauteur : le couple, la personne fêtée…
        <input type="file" name="cover_photo" accept="image/*">
    </label>
    @if ($event?->cover_photo)
        <img src="{{ asset('storage/'.$event->cover_photo) }}" alt="" style="max-width:140px;margin-top:.8rem;border-radius:12px">
    @endif
</fieldset>

<fieldset>
    <legend>Choisissez un modèle</legend>
    <style>
        .mini { display:grid; place-items:center; height:110px; margin-bottom:.5rem; border-radius:10px; font-size:1.3rem; }
        .mini-classique { background:#fffdf8; border:4px double #c9a45c; color:#b08a3e; font-family:Georgia,serif; }
        .mini-jardin { background:radial-gradient(circle at 90% 8%,#d8697c 0 14%,#7d9b76 15% 22%,transparent 23%),radial-gradient(circle at 10% 92%,#f3c1c6 0 14%,#7d9b76 15% 22%,transparent 23%),#eef4ea; color:#3f5d3a; font-family:cursive; }
        .mini-royal { background:#111a36; border:2px solid #d4af37; color:#d4af37; font-family:Georgia,serif; letter-spacing:.15em; }
        .mini-moderne { background:#fff; border:1px solid #111; border-bottom-width:10px; color:#111; font-weight:800; text-transform:uppercase; }
        .mini-pagne { background:repeating-conic-gradient(#0f5c4a 0 25%,#e3a21a 0 50%) 0 0/28px 28px; color:#3b1d0f; font-weight:800; }
        .mini-pagne span { padding:.3rem .8rem; border-radius:8px; background:#fff8ea; }
    </style>
    <div class="choices">
        @foreach (['classique' => 'Classique', 'jardin' => 'Jardin fleuri', 'royal' => 'Royal', 'moderne' => 'Moderne', 'pagne' => 'Pagne'] as $value => $label)
            <label class="choice">
                <span class="mini mini-{{ $value }}"><span>A &amp; R</span></span>
                <input type="radio" name="template" value="{{ $value }}" @checked(old('template', $event->template ?? 'classique') === $value)> {{ $label }}
            </label>
        @endforeach
    </div>
    <div class="choices" style="margin-top:.7rem">
        @foreach (\App\Support\Templates::EXTRA as $value => [$label, $page, $card, $ink, $gold, $font])
            <label class="choice">
                <span class="mini" style="background:{{ $page }}"><span style="padding:.3rem .8rem; border-radius:8px; background:{{ $card }}; color:{{ $ink }}; font-family:{{ $font }}">A &amp; R</span></span>
                <input type="radio" name="template" value="{{ $value }}" @checked(old('template', $event->template ?? 'classique') === $value)> {{ $label }}
            </label>
        @endforeach
    </div>
    <small style="display:block;margin-top:.6rem">Les modèles proposés dépendent du type d’événement.</small>
</fieldset>

<fieldset>
    <legend>Votre carte (facultatif)</legend>
    <label class="f" style="clear:both">Image créée avec Canva ou un autre outil (PNG ou JPG)
        <input type="file" name="card_image" accept="image/*">
    </label>
    @if ($event?->card_image)
        <img src="{{ asset('storage/'.$event->card_image) }}" alt="Carte actuelle" style="max-width:200px;margin-top:.8rem;border-radius:12px">
    @endif
</fieldset>

<fieldset>
    <legend>Les couleurs de l’invitation</legend>
    <div class="grid2">
        <label class="f">Couleur principale
            <input type="color" name="color_main" value="{{ old('color_main', $event?->color_main ?? '#7f9a76') }}" style="height:52px">
        </label>
        <label class="f">Couleur des détails
            <input type="color" name="color_accent" value="{{ old('color_accent', $event?->color_accent ?? '#8b1e2d') }}" style="height:52px">
        </label>
    </div>
</fieldset>

<fieldset>
    <legend><x-ico name="users"/> Les invités</legend>
    @unless ($event)
        <div class="choices" style="margin-bottom:1rem">
            <label class="choice"><input type="radio" name="link_mode" value="shared" @checked($mode === 'shared')> Lien partagé<small>Un seul lien pour tous</small></label>
            <label class="choice"><input type="radio" name="link_mode" value="personal" @checked($mode === 'personal')> Liens personnels<small>Un lien par invité</small></label>
        </div>
    @endunless
    <div class="grid2">
        <label class="f">Places maximum (facultatif)
            <input type="number" min="1" name="max_guests" value="{{ old('max_guests', $event?->max_guests) }}">
        </label>
        <label class="f">Répondre avant le (facultatif)
            <input type="datetime-local" name="rsvp_deadline" value="{{ old('rsvp_deadline', $event?->rsvp_deadline?->format('Y-m-d\TH:i')) }}">
        </label>
        <label class="full">
            <input type="checkbox" name="requires_approval" value="1" @checked($errors->any() ? old('requires_approval') : $event?->requires_approval)>
            Valider chaque invité avant de délivrer le badge
        </label>
    </div>
</fieldset>

<script>
    // Tout le formulaire s'adapte au type d'événement
    const forms = {
        mariage: { about: 'Les mariés', p1: 'Nom de la mariée', family: true, title: 'Mariage d’Aïcha et Romaric', date: 'Date principale', place: 'Salle, quartier, ville', story: 'Votre histoire, un mot aux invités', ceremonies: 'Cérémonies du mariage', rows: 6, choices: ['Remise de dot', 'Mariage civil', 'Bénédiction nuptiale', 'Réception', 'Soirée dansante'], program: '10h : Mariage civil\n13h : Bénédiction\n19h : Soirée', dress: 'Vert émeraude et or' },
        anniversaire: { about: 'La personne fêtée', p1: 'Nom de la personne fêtée', family: false, title: 'Les 30 ans de Koffi', date: 'Date de la fête', place: 'Lieu de la fête', story: 'Un mot pour vos invités', ceremonies: 'Moments de la fête', rows: 2, choices: ['Fête d’anniversaire', 'Dîner', 'Soirée dansante'], program: '18h : Accueil\n20h : Gâteau\n21h : Danse', dress: 'Une touche de violet' },
        bapteme: { about: 'L’enfant baptisé', p1: 'Nom de l’enfant', family: true, title: 'Baptême de Grâce', date: 'Date du baptême', place: 'Église ou salle', story: 'Un mot de la famille', ceremonies: 'Cérémonies du baptême', rows: 3, choices: ['Messe de baptême', 'Culte', 'Réception'], program: '09h : Célébration\n12h : Repas', dress: 'Blanc' },
        deuil: { about: 'La personne défunte', p1: 'Nom de la personne défunte', family: true, title: 'Obsèques de …', date: 'Date de l’inhumation', place: 'Lieu de la cérémonie', story: 'Hommage, mot de la famille', ceremonies: 'Déroulement des obsèques', rows: 5, choices: ['Veillée de prières', 'Levée de corps', 'Messe d’enterrement', 'Inhumation', 'Réception'], program: '08h : Levée de corps\n10h : Messe\n12h : Inhumation', dress: 'Noir et blanc' },
        autre: { about: 'Présentation', p1: 'Nom de la personne à l’honneur (facultatif)', family: false, title: 'Titre de votre événement', date: 'Date de l’événement', place: 'Lieu', story: 'Description', ceremonies: 'Moments de l’événement', rows: 4, choices: ['Ouverture', 'Cocktail', 'Dîner'], program: '18h : Accueil', dress: 'Tenue libre' },
    };
    const field = name => document.querySelector(`.ev [name="${name}"]`);
    const caption = (input, value) => {
        const node = [...input.closest('label').childNodes].find(n => n.nodeType === 3 && n.textContent.trim());
        if (node) node.textContent = value + ' ';
    };
    const legend = (input, value) => {
        const node = [...input.closest('fieldset').querySelector('legend').childNodes].filter(n => n.nodeType === 3).pop();
        node.textContent = ' ' + value;
    };
    const adapt = () => {
        const type = field('type') && document.querySelector('[name=type]:checked').value;
        const t = forms[type];
        const wedding = type === 'mariage';
        document.querySelector('[data-person="2"]').style.display = wedding ? 'grid' : 'none';
        document.querySelector('[data-role="1"]').textContent = t.p1;
        document.querySelector('[data-role="2"]').textContent = 'Nom du marié';
        field('person1_family').closest('label').style.display = t.family ? '' : 'none';
        legend(field('story'), t.about);
        legend(field('ceremonies[0][title]'), t.ceremonies);
        field('title').placeholder = t.title;
        field('location').placeholder = t.place;
        caption(field('starts_at'), t.date);
        caption(field('story'), t.story);
        field('program').placeholder = t.program;
        field('dress_code').placeholder = t.dress;
        document.getElementById('ceremony-types').replaceChildren(...t.choices.map(c => new Option(c, c)));
        for (let i = 0; i < 6; i++) {
            const row = field(`ceremonies[${i}][title]`).closest('.grid2');
            const filled = [...row.querySelectorAll('input')].some(x => x.value);
            row.style.display = i < t.rows || filled ? '' : 'none';
        }
    };
    document.querySelectorAll('[name=type]').forEach(r => r.addEventListener('change', adapt));
    adapt();

    // Réduire les photos avant l'envoi (limite de 2 Mo)
    document.querySelectorAll('.ev input[type=file]').forEach(input => input.addEventListener('change', async () => {
        if (!input.files[0]) return;
        try {
            const bmp = await createImageBitmap(input.files[0]);
            const scale = Math.min(1, (['card_image', 'cover_photo'].includes(input.name) ? 1600 : 1000) / Math.max(bmp.width, bmp.height));
            const canvas = document.createElement('canvas');
            canvas.width = bmp.width * scale;
            canvas.height = bmp.height * scale;
            canvas.getContext('2d').drawImage(bmp, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise(ok => canvas.toBlob(ok, 'image/jpeg', 0.85));
            const data = new DataTransfer();
            data.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
            input.files = data.files;
        } catch (e) {
            // Si la réduction échoue, on garde la photo d'origine
        }
    }));
</script>

<script>
    // Couleurs proposées selon le type (seulement pour un nouvel événement)
    @unless ($event)
        const palettes = { mariage: ['#7f9a76', '#8b1e2d'], anniversaire: ['#6a2c91', '#e8590c'], bapteme: ['#7fa8c9', '#2f5d80'], deuil: ['#2f3238', '#6b6e76'], autre: ['#3d5a80', '#c1666b'] };
        document.querySelectorAll('[name=type]').forEach(r => r.addEventListener('change', () => {
            [document.querySelector('[name=color_main]').value, document.querySelector('[name=color_accent]').value] = palettes[r.value];
        }));
    @endunless
</script>

<script>
    // Ne montrer que les modèles qui conviennent au type choisi
    const allowed = @json(\App\Support\Templates::FOR);
    const filterTemplates = () => {
        const list = allowed[document.querySelector('[name=type]:checked').value];
        const radios = [...document.querySelectorAll('.ev [name=template]')];
        radios.forEach(r => r.closest('label').style.display = list.includes(r.value) ? '' : 'none');
        if (!radios.some(r => r.checked && list.includes(r.value))) {
            radios.find(r => r.value === list[0]).checked = true;
        }
    };
    document.querySelectorAll('[name=type]').forEach(r => r.addEventListener('change', filterTemplates));
    filterTemplates();
</script>

<script>
    const ageField = () => document.getElementById('age-field').style.display =
        document.querySelector('[name=type]:checked').value === 'anniversaire' ? '' : 'none';
    document.querySelectorAll('[name=type]').forEach(r => r.addEventListener('change', ageField));
    ageField();
</script>
