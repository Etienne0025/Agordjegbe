@php $t = $event->theme(); $tpl = \App\Support\Templates::resolve($event->type, $event->template); @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }}</title>
    <meta property="og:image" content="{{ asset('images/envelope.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="Vous avez reçu une invitation. Touchez pour l’ouvrir.">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Cinzel:wght@500&family=Montserrat:wght@400;800&family=Great+Vibes&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; }
        body { min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:1rem; overflow-x:hidden; background:radial-gradient(circle at top,#7d2448,#2e0819); font-family:Nunito,system-ui,sans-serif; color:#4a102a; text-align:center; }
        [hidden] { display:none !important; }
        h1 { font-family:'Great Vibes',cursive; font-weight:400; font-size:clamp(2.6rem,12vw,4rem); line-height:1.2; overflow-wrap:anywhere; }
        .intro { color:#fff; }
        .env { position:relative; width:min(320px,90vw); aspect-ratio:3/2; margin:2rem auto; border:0; background:none; cursor:pointer; perspective:800px; animation:float 3s ease-in-out infinite; }
        .env i { position:absolute; inset:0; }
        .back { background:#d9bd85; }
        .front { background:#efdcb0; clip-path:polygon(0 0,50% 58%,100% 0,100% 100%,0 100%); }
        .flap { background:#e5cc98; clip-path:polygon(0 0,100% 0,50% 60%); transform-origin:top; transition:transform .8s; }
        .seal { position:absolute; top:42%; left:50%; width:60px; height:60px; margin-left:-30px; border-radius:50%; background:#8e1b3a; display:grid; place-items:center; fill:#fff; box-shadow:0 4px 10px rgba(0,0,0,.3); transition:opacity .3s; }
        .open .flap { transform:rotateX(180deg); }
        .open .seal { opacity:0; }
        .card { position:relative; width:min(420px,100%); padding:2rem 1.2rem; border-radius:20px; border:2px solid #e3b355; background:#fffaf6; animation:rise 1s ease; }
        .date { margin:1rem 0; padding:.8rem 0; border-block:1px solid #e3b355; font-weight:700; }
        .count { display:flex; justify-content:center; gap:.5rem; margin:1rem 0; }
        .count div { flex:1; padding:.5rem 0; border-radius:10px; background:#fbeef2; font-size:.8rem; }
        .count b { display:block; font-size:1.4rem; }
        form { display:grid; gap:.8rem; margin-top:1.2rem; }
        input[type=text] { width:100%; padding:.8rem; border:1px solid #ddcdd3; border-radius:10px; font:inherit; }
        .photo { display:grid; justify-items:center; gap:.5rem; padding:1rem; border:2px dashed #e3b355; border-radius:14px; cursor:pointer; }
        .photo input { max-width:100%; }
        .preview { width:110px; height:110px; border-radius:50%; object-fit:cover; }
        .send { padding:.9rem; border:0; border-radius:99px; background:#8e1b3a; color:#fff; font:700 1rem Nunito,system-ui,sans-serif; cursor:pointer; }
        .error { color:#b00020; }
        .splash { color:#fff; cursor:pointer; }
        .couple { display:flex; justify-content:center; align-items:center; gap:.8rem; margin:1rem 0; }
        .couple img { width:min(130px,38vw); aspect-ratio:1; border-radius:50%; object-fit:cover; border:4px solid #e3b355; }
        .splash img { animation:left 1.4s ease both; }
        .splash img + img { animation-name:right; }
        .rings { width:180px; fill:none; stroke:#e3b355; stroke-width:5; }
        .rings circle { stroke-dasharray:252; animation:draw 2s .5s ease both; }
        .splash h1 { animation:rise 1s 1.2s ease both; }
        .info { margin-top:1rem; white-space:pre-line; }
        .info b { display:block; color:#8e1b3a; }
        @keyframes left { from { opacity:0; transform:translateX(-60vw) rotate(-90deg); } }
        @keyframes right { from { opacity:0; transform:translateX(60vw) rotate(90deg); } }
        @keyframes draw { from { stroke-dashoffset:252; } }
        .ceremony { margin-top:1rem; padding:1rem; border:1px solid #e3b355; border-radius:14px; }
        .ceremony b { display:block; color:#8e1b3a; font-size:1.2rem; }
        .card a { color:inherit; }
        .fall { position:fixed; top:-30px; fill:#f2a7b5; pointer-events:none; animation:fall linear infinite; }
        @keyframes float { 50% { transform:translateY(-10px); } }
        @keyframes rise { from { opacity:0; transform:translateY(60px) scale(.95); } }
        @keyframes fall { to { transform:translateY(110vh) rotate(360deg); } }
        @media (prefers-reduced-motion:reduce) { * { animation:none !important; transition:none !important; } .fall { display:none; } }
        .anim { opacity:0; transform:translateY(50px) scale(.9); transition:opacity .9s ease, transform .9s cubic-bezier(.2,.8,.2,1.2); }
        .anim.left { transform:translateX(-40px); }
        .anim.right { transform:translateX(40px); }
        .anim.zoom { transform:scale(.3); }
        .anim.spin { transform:scale(0) rotate(-200deg); }
        .anim.show { opacity:1; transform:none; }
        .card { overflow:hidden; }
        .ceremony.show { animation:glow 2.4s 1s ease-in-out infinite; }
        @keyframes glow { 50% { box-shadow:0 0 22px rgba(227,179,85,.7); } }
        @media (prefers-reduced-motion:reduce) { .anim { opacity:1; transform:none; } }
        .card { width:min(520px,100%); padding:0 0 1.5rem; border:0; }
        .card section { padding:2rem 1rem; }
        .card > p, .card > .count, .card > form { margin-inline:1rem; }
        .cover { position:relative; background:var(--main); color:var(--on-main); }
        .cover::before { content:""; position:absolute; inset:1rem; border:1px solid currentColor; border-radius:120px 0 0 0; opacity:.6; pointer-events:none; }
        .cover h1 { font:400 clamp(3rem,15vw,4.6rem)/1.05 'Cormorant Garamond',serif; margin:1rem 0; }
        .cover em { opacity:.6; }
        .kicker { font:600 1.8rem 'Cormorant Garamond',serif; text-transform:uppercase; }
        .flowers { position:absolute; top:0; right:0; width:35%; }
        .wide { max-width:100%; }
        .save { background:color-mix(in srgb, var(--main) 88%, black); color:var(--on-main); }
        .save h2 { font:400 4rem/1 'Great Vibes',cursive; }
        .save h2 small { display:block; font:400 1.5rem 'Cormorant Garamond',serif; }
        .month { max-width:320px; margin:1.5rem auto; }
        .month h3 { font:400 2rem 'Great Vibes',cursive; }
        .grid { display:grid; grid-template-columns:repeat(7,1fr); row-gap:.3rem; }
        .grid b { background:#eee; color:#333; padding:.2rem 0; }
        .grid .sunday { color:#c00; }
        .grid span { position:relative; z-index:0; aspect-ratio:1; display:grid; place-items:center; font-weight:700; }
        .grid .marked::before { content:"{{ $t['mark'] }}"; position:absolute; z-index:-1; font-size:2.8rem; line-height:1; color:var(--accent); }
        .grid .marked { color:var(--on-accent); animation:beat 1.3s infinite; }
        .infoline a { display:block; font-size:1.3rem; text-decoration:none; }
        .families { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:1rem; }
        .families strong { display:block; font:400 2.8rem/1 'Cormorant Garamond',serif; color:var(--main); }
        .families span { font:400 1.6rem 'Cormorant Garamond',serif; text-transform:uppercase; color:var(--accent); }
        .ceremony { position:relative; margin-top:1.8rem; padding:1.5rem 1rem 2rem; border:0; border-radius:28px; background:color-mix(in srgb, var(--main) 65%, black); color:#fffaf2; }
        .ceremony h3 { font:400 2.2rem/1.1 'Cormorant Garamond',serif; text-transform:uppercase; }
        .ceremony big { font:400 3.2rem 'Cormorant Garamond',serif; }
        .day { text-transform:uppercase; }
        .hour { position:absolute; right:1rem; bottom:-1rem; padding:.3rem 1rem; border-radius:14px; background:#fffaf2; color:var(--accent); font:700 1.4rem 'Cormorant Garamond',serif; }
        .send { background:var(--accent); color:var(--on-accent); }
        @keyframes beat { 50% { transform:scale(1.15); } }
        :root { --gold:#c9a45c; }
        body { background:radial-gradient(circle at 20% 15%,#fff 0 4%,transparent 14%), radial-gradient(circle at 80% 70%,#fff 0 5%,transparent 16%), #efe6d4; }
        .intro { color:#6b5a3e; transition:opacity .7s, transform .7s; }
        .intro.leave { opacity:0; transform:scale(1.15); }
        .to { font:italic 1.3rem 'Cormorant Garamond',serif; }
        .hint { letter-spacing:.2em; text-transform:uppercase; font-size:.8rem; }
        .env { margin:8rem auto 2rem; animation:none; filter:drop-shadow(0 14px 18px rgba(90,68,32,.25)); }
        .back { background:#d9c59a; }
        .front { background:#ecddba; }
        .flap { background:#e2cfa5; z-index:2; transition:transform .8s, opacity .2s .6s, z-index 0s .4s; }
        .letter { position:absolute; inset:10px 16px; display:flex; flex-direction:column; align-items:center; padding:1rem .5rem; background:#fffdf8; color:var(--gold); transition:transform 1.2s .8s cubic-bezier(.2,.8,.2,1); }
        .letter strong { font:400 1.7rem/1.2 'Cormorant Garamond',serif; }
        .letter small { font-size:.65rem; letter-spacing:.2em; color:#8a7a5c; }
        .front { pointer-events:none; }
        .open .letter { transform:translateY(-75%); }
        .seal { z-index:3; font:600 1.1rem 'Cormorant Garamond',serif; color:#fff; background:radial-gradient(circle at 35% 30%,color-mix(in srgb,var(--accent) 65%,white),var(--accent) 70%); animation:beat 1.6s infinite; }
        .confetti { position:fixed; top:50%; left:50%; width:8px; height:12px; border-radius:50% 0; animation:burst 2s ease-out both; z-index:5; }
        @keyframes burst { to { transform:translate(var(--x),var(--y)) rotate(720deg); opacity:0; } }
        .card { background:transparent; }
        .card section, .card > .count, .card > form, .card > p { border-radius:20px; }
        .card .arch { margin-bottom:1rem; min-height:90vh; display:flex; flex-direction:column; justify-content:center; background:#fffdf8; border-radius:999px 999px 20px 20px; padding-top:5rem; box-shadow:0 12px 30px rgba(90,68,32,.15); }
        .arch h1 { font:400 clamp(3rem,15vw,4.4rem)/1.1 'Cormorant Garamond',serif; color:var(--gold); margin:1rem 0; }
        .arch em { display:block; font-size:1.8rem; color:#4a3b25; }
        .small { font-size:.75rem; letter-spacing:.2em; text-transform:uppercase; }
        .bigdate { display:flex; justify-content:center; align-items:center; gap:1rem; margin:1.2rem 0; text-transform:uppercase; }
        .bigdate b { font:600 2.8rem 'Cormorant Garamond',serif; border-inline:1px solid var(--gold); padding:0 1rem; }
        .scroll { margin-top:1.5rem; animation:float 1.6s ease-in-out infinite; }
        .save, .details { margin-bottom:1rem; }
        .details { background:#fffdf8; }
        .count { background:#fffdf8; padding:1rem; margin-bottom:1rem; }
        .pill { display:inline-block; margin-top:.8rem; padding:.6rem 1.3rem; border-radius:99px; background:var(--gold); color:#fff !important; font-weight:700; text-decoration:none; }
        .card form { background:#fffdf8; padding:1.2rem; }
        .agenda, .legend { list-style:none; padding:0; }
        .agenda { margin:1.2rem 0; }
        .agenda li { padding:.7rem 0; border-bottom:1px solid var(--gold); }
        .agenda li b { display:block; font:600 1.5rem 'Cormorant Garamond',serif; color:var(--accent); }
        .legend { margin-top:.8rem; }
        .legend b { display:inline-block; min-width:2.2rem; margin-right:.4rem; border-radius:8px; background:var(--accent); color:var(--on-accent); }
        .legend li { margin-bottom:.4rem; }
        .panels { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:2rem .8rem; margin:1.5rem 0 2rem; }
        .panels .ceremony { margin:0; padding:1.5rem .7rem 2rem; }
        .panels h3 { font-size:1.8rem; overflow-wrap:anywhere; }
        .card .arch { position:relative; min-height:0; padding:3rem 1.8rem; border-radius:18px; border:1px solid var(--gold); outline:1px solid var(--gold); outline-offset:-10px; }
        .leaf { position:absolute; width:110px; height:110px; background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' fill='%23c9a45c'%3E%3Cpath d='M4 4C40 8 70 30 92 92' fill='none' stroke='%23c9a45c' stroke-width='1.5'/%3E%3Cpath d='M22 9q18-12 27 2-14 10-27-2M46 22q20-6 24 10-16 6-24-10M66 44q20 0 18 17-16 0-18-17M9 22q-12 18 2 27 10-14-2-27M22 46q-6 20 10 24 6-16-10-24M44 66q0 20 17 18 0-16-17-18'/%3E%3C/svg%3E") center/contain no-repeat; animation:sway 4s ease-in-out infinite; }
        .leaf.top { top:14px; left:14px; }
        .leaf.bottom { right:14px; bottom:14px; rotate:180deg; }
        .top-rings { width:110px; margin:0 auto 1rem; fill:none; stroke:var(--gold); stroke-width:5; }
        .top-rings circle { stroke-dasharray:240; animation:draw 2.5s ease both; }
        .arch > p, .arch > h1, .arch > .bigdate, .arch > .agenda, .arch > .couple { position:relative; }
        .arch h1 { overflow-wrap:anywhere; }
        @keyframes sway { 50% { transform:rotate(5deg); } }
        @media (max-width:420px) { .leaf { width:70px; height:70px; } }
        /* La carte sort entièrement de l'enveloppe et passe devant */
        .env { margin-top:12rem; }
        .env .letter { bottom:auto; min-height:calc(100% - 20px); justify-content:center; transition:transform 1.2s .8s cubic-bezier(.2,.8,.2,1), z-index 0s 1.2s; }
        .env.open .letter { z-index:4; transform:translateY(-105%); box-shadow:0 10px 24px rgba(90,68,32,.3); }
        .letter strong { overflow-wrap:anywhere; }
        .to, .hint { transition:opacity .4s; }
        .intro:has(.open) .to, .intro:has(.open) .hint { opacity:0; }
        /* Variantes par type d'événement */
        .type-anniversaire { --gold:#d9822b; }
        .type-anniversaire .fall { fill:var(--accent); top:auto; bottom:-40px; animation-name:rise-up; }
        .type-anniversaire .fall:nth-of-type(even) { fill:#f4b400; }
        .type-anniversaire .arch h1 { animation:float 2s ease-in-out infinite; }
        .type-bapteme { --gold:#7fa8c9; }
        .type-bapteme .fall { fill:#a9c8e0; }
        .type-deuil { --gold:#8c8c93; background:#1f2126; }
        .type-deuil .intro { color:#e6e6e9; }
        .type-deuil .env, .type-deuil .seal, .type-deuil .grid .marked, .type-deuil .ceremony.show, .type-deuil .scroll { animation:none; }
        .type-deuil .back { background:#b9b9bf; }
        .type-deuil .front { background:#d8d8dc; }
        .type-deuil .flap { background:#c9c9ce; }
        .type-deuil .leaf { display:none; }
        .type-deuil .anim { transform:none; transition:opacity 1.6s ease; }
        @keyframes rise-up { to { transform:translateY(-115vh) rotate(20deg); } }
        /* Décors */
        .own-card { display:block; width:100%; margin-bottom:1rem; border-radius:18px; box-shadow:0 18px 40px rgba(60,40,20,.3); }
        .bouquet { position:absolute; width:150px; height:150px; pointer-events:none; animation:sway 5s ease-in-out infinite; z-index:1; }
        .bouquet.a { top:-22px; right:-18px; }
        .bouquet.b { bottom:-22px; left:-18px; rotate:180deg; }
        .spark { position:fixed; width:6px; height:6px; border-radius:50%; background:var(--gold); box-shadow:0 0 12px 4px var(--gold); pointer-events:none; animation:twinkle ease-in-out infinite; }
        .arch h1, .letter strong { background:linear-gradient(100deg,var(--gold) 30%,#fff3cf 50%,var(--gold) 70%); background-size:250% 100%; -webkit-background-clip:text; background-clip:text; color:transparent; }
        .arch h1 { animation:shimmer 4s linear infinite; }
        .card .arch, .card .details { background-image:radial-gradient(rgba(150,120,70,.09) 1px,transparent 1px); background-size:9px 9px; }
        .type-deuil .arch h1 { animation:none; }
        .type-deuil .spark { display:none; }
        @keyframes twinkle { 0%,100% { opacity:0; transform:scale(.4); } 50% { opacity:.8; transform:scale(1.2) translateY(-14px); } }
        @keyframes shimmer { from { background-position:150% 0; } to { background-position:-100% 0; } }
        @media (max-width:420px) { .bouquet { width:100px; height:100px; } }
        /* ===== Modèle Jardin ===== */
        body.tpl-jardin { background:linear-gradient(160deg,#eef4ea,#f9e9ec); }
        .tpl-jardin .card .arch { border-radius:180px 18px; background-color:#fbfdf9; }
        .tpl-jardin .arch h1 { font-family:'Great Vibes',cursive; }
        .tpl-jardin .bouquet { width:200px; height:200px; }
        .tpl-jardin .leaf { display:none; }

        /* ===== Modèle Royal ===== */
        body.tpl-royal { --gold:#d4af37; background:radial-gradient(circle at top,#22306a,#070b1a); }
        .tpl-royal .intro { color:#f0e2b6; }
        .tpl-royal .back { background:#0f1733; }
        .tpl-royal .front { background:#1b2752; }
        .tpl-royal .flap { background:#141f45; }
        .tpl-royal .card .arch, .tpl-royal .card .details, .tpl-royal .card > .count, .tpl-royal .card form, .tpl-royal .save { background-color:#111a36; color:#f4ead0; border:1px solid var(--gold); }
        .tpl-royal .count div { background:#1b2752; }
        .tpl-royal .arch em, .tpl-royal .families strong, .tpl-royal .families span, .tpl-royal .agenda li b, .tpl-royal .info b { color:#e8cd7a; }
        .tpl-royal .arch h1, .tpl-royal .families strong, .tpl-royal h2, .tpl-royal h3 { font-family:'Cinzel',serif; }
        .tpl-royal .arch h1 { font-size:clamp(2.2rem,11vw,3.4rem); }
        .tpl-royal .leaf { display:none; }

        /* ===== Modèle Moderne ===== */
        body.tpl-moderne { background:#f2f2f0; font-family:Montserrat,sans-serif; }
        .tpl-moderne .intro { color:#111; }
        .tpl-moderne .card section, .tpl-moderne .ceremony, .tpl-moderne .card form, .tpl-moderne .card .arch { border-radius:0; }
        .tpl-moderne .card .arch { outline:0; border:0; border-top:14px solid var(--accent); border-bottom:14px solid var(--main); background:#fff; }
        .tpl-moderne .arch h1, .tpl-moderne .families strong, .tpl-moderne h2, .tpl-moderne h3, .tpl-moderne .month h3 { font-family:Montserrat,sans-serif; font-weight:800; text-transform:uppercase; }
        .tpl-moderne .arch h1 { background:none; color:#111; animation:none; font-size:clamp(2rem,10vw,3.2rem); }
        .tpl-moderne .leaf, .tpl-moderne .top-rings, .tpl-moderne .spark, .tpl-moderne .fall { display:none; }

        /* ===== Modèle Pagne ===== */
        body.tpl-pagne { background:radial-gradient(circle,var(--accent) 0 22%,transparent 23%) 0 0/48px 48px, repeating-conic-gradient(var(--main) 0 25%,#e3a21a 0 50%) 0 0/48px 48px; }
        .tpl-pagne .intro { padding:1.5rem; border-radius:24px; background:#fff8ea; color:#3b1d0f; }
        .tpl-pagne .card .arch { outline:0; border:10px solid transparent; border-radius:24px; background:linear-gradient(#fff8ea,#fff8ea) padding-box, repeating-linear-gradient(45deg,var(--main) 0 12px,#e3a21a 12px 24px,var(--accent) 24px 36px) border-box; }
        .tpl-pagne .leaf { display:none; }
        /* Rideau kraft */
        .curtain { position:fixed; inset:0; z-index:10; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:1.2rem; color:#3b2a18; }
        .curtain.leave { opacity:1; transform:none; }
        .curtain .f { position:absolute; inset:0; z-index:-1; transition:transform 1.6s .5s cubic-bezier(.7,0,.3,1); filter:drop-shadow(0 0 12px rgba(0,0,0,.3)); }
        .curtain .f::before { content:""; position:absolute; inset:0; background:var(--kraft); clip-path:var(--clip); }
        .curtain .left { --kraft:#c2a17a; --clip:polygon(0 0,50% 50%,0 100%); }
        .curtain .right { --kraft:#b8966e; --clip:polygon(100% 0,50% 50%,100% 100%); }
        .curtain .bottom { --kraft:#cdae88; --clip:polygon(0 100%,50% 47%,100% 100%); }
        .curtain .top { --kraft:#d5b892; --clip:polygon(0 0,100% 0,50% 54%); }
        .curtain .to, .curtain .hint { padding:.5rem 1.2rem; border-radius:12px; background:rgba(255,250,240,.85); }
        .wax { width:120px; height:120px; border:6px solid #bd9750; border-radius:50%; background:radial-gradient(circle at 35% 30%,#d9b86f,#a8823c); color:#fff; font:600 2rem 'Cormorant Garamond',serif; cursor:pointer; box-shadow:0 8px 18px rgba(0,0,0,.35); animation:beat 1.6s infinite; }
        .curtain:has(.open) { background:transparent; pointer-events:none; }
        .curtain:has(.open) .left { transform:translateX(-110%); }
        .curtain:has(.open) .right { transform:translateX(110%); }
        .curtain:has(.open) .bottom { transform:translateY(110%); }
        .curtain:has(.open) .top { transform:translateY(-110%); }
        .curtain:has(.open) .wax, .curtain:has(.open) .to, .curtain:has(.open) .hint { opacity:0; transition:opacity .4s; animation:none; }
        .type-deuil .curtain .f::before { filter:grayscale(1); }

        /* Grande photo */
        .card .hero { position:relative; padding:0; margin-bottom:1rem; min-height:92vh; display:flex; flex-direction:column; justify-content:flex-end; overflow:hidden; border-radius:20px; background:var(--main); }
        .shots { position:absolute; inset:0; display:flex; }
        .shots img { flex:1; min-width:0; height:100%; object-fit:cover; filter:grayscale(1); animation:zoom 14s ease-out both; }
        .over { position:relative; padding:8rem 1rem 1.5rem; background:linear-gradient(transparent,#fffdf8 30%); color:#2b2420; }
        .script { font:400 3rem/1.1 'Great Vibes',cursive; }
        .over h1 { font:600 clamp(2.2rem,11vw,3.2rem)/1.2 'Cormorant Garamond',serif; color:var(--accent); }
        .when { margin:.8rem 0; font-weight:700; }
        .part { font:400 3rem/1.2 'Great Vibes',cursive; margin-bottom:1rem; }

        /* Ligne du temps */
        .card .panels { display:block; margin-left:.6rem; padding-left:1.3rem; border-left:3px solid var(--gold); text-align:left; }
        .card .panels .ceremony { position:relative; margin:0 0 1.8rem; padding:0; background:none; color:inherit; animation:none; }
        .card .panels .ceremony::before { content:""; position:absolute; left:calc(-1.3rem - 10px); top:.5rem; width:11px; height:11px; border:3px solid var(--gold); border-radius:50%; background:#fff; }
        .card .panels h3 { color:var(--accent); font-size:1.6rem; }
        .card .panels .hour { position:static; display:inline-block; padding:0; background:none; }
        .card .panels big { font-size:1.6rem; }

        .finale { position:relative; margin:1.5rem 0 0; border-radius:20px; overflow:hidden; }
        .finale img { display:block; width:100%; max-height:80vh; object-fit:cover; }
        .finale figcaption { position:absolute; inset:auto 0 0; padding:3rem 1rem 1.2rem; background:linear-gradient(transparent,rgba(30,18,10,.85)); color:#fff; font:400 2.6rem 'Great Vibes',cursive; }
        .finale small { display:block; font:400 1rem Nunito,sans-serif; }
        .type-deuil .finale img { filter:grayscale(1); }
        .type-deuil .shots img, .type-deuil .wax { animation:none; }
        @keyframes zoom { to { transform:scale(1.1); } }
    </style>
    @if (isset(\App\Support\Templates::EXTRA[$tpl]))
        @php [, $page, $cardBg, $ink, $gold, $font, $frame] = \App\Support\Templates::EXTRA[$tpl]; @endphp
        <style>
            body { --gold:{!! $gold !!}; }
            body[class] { background:{!! $page !!}; }
            body .card .arch, body .card .details, body .card > .count, body .card form, body .card .save { background-color:{{ $cardBg }}; background-image:none; color:{!! $ink !!}; }
            body .card .arch { outline:0; border:{!! $frame !!}; }
            body .arch h1, body .families strong, body .save h2 { font-family:{!! $font !!}; }
            body .arch em, body .families strong, body .families span, body .agenda li b, body .info b { color:{!! $ink !!}; }
            body .count div { background:transparent; border:1px solid {{ $gold }}; }
            body .intro { padding:1.2rem; border-radius:20px; background:{{ $cardBg }}; color:{!! $ink !!}; }
            body .leaf { display:none; }
        </style>
    @endif
</head>
<body data-flowers="{{ (\App\Support\Templates::EXTRA[$tpl][7] ?? true) ? 1 : 0 }}" class="type-{{ $event->type }} tpl-{{ $tpl }}">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="heart" viewBox="0 0 24 24">@if ($t['shape'] === 'balloon')
        <path d="M12 2c4 0 7 3 7 7 0 5-4 8-7 8s-7-3-7-8c0-4 3-7 7-7zm-1 15h2l1 3h-4z"/>
    @elseif ($t['shape'] === 'dove')
        <path d="M3 13c5 0 6-2 6-4 0 0 1 3 4 3 0-4 3-8 8-9-1 3-1 5-2 7 0 7-5 11-10 10l-5 1 3-4z"/>
    @else
        <path d="M12 21C-6 9 5-2 12 6c7-8 18 3 0 15z"/>
    @endif</symbol></svg>

    <div class="intro curtain" id="intro">
        <i class="f left"></i><i class="f right"></i><i class="f bottom"></i><i class="f top"></i>
        <p class="to">{{ $t['to'] }}{!! $guest ? '<br><b>'.e($guest->first_name).'</b>' : '' !!}</p>
        <button type="button" class="wax" id="env" aria-label="Ouvrir l’invitation">{{ collect([$event->person1_name, $event->person2_name])->filter()->map(fn ($n) => mb_strtoupper(mb_substr($n, 0, 1)))->join('&') ?: $t['seal'] }}</button>
        <p class="hint">Touchez le sceau</p>
    </div>

    @php
        $main = $event->mainColor();
        $accent = $event->accentColor();
        $people = collect([[$event->person1_name, $event->person1_family], [$event->person2_name, $event->person2_family]])
            ->filter(fn ($p) => filled($p[0]))
            ->map(fn ($p) => ['first' => \Illuminate\Support\Str::before($p[0], ' '), 'last' => str_contains($p[0], ' ') ? \Illuminate\Support\Str::after($p[0], ' ') : '', 'family' => $p[1]]);
        $ceremonies = collect($event->ceremonies)->map(fn ($c) => $c + ['when' => \Illuminate\Support\Carbon::parse($c['date'])])->sortBy('when');
        $months = $ceremonies->pluck('when')->push($event->starts_at)->sort()->groupBy(fn ($d) => $d->format('Y-m'));
        $decor = fn ($file) => file_exists(public_path('images/decor/'.$file)) ? asset('images/decor/'.$file) : null;
    @endphp
    <style>:root { --main:{{ $main }}; --accent:{{ $accent }}; --on-main:{{ $event->inkOn($main) }}; --on-accent:{{ $event->inkOn($accent) }}; }</style>

    <main class="card" id="card" hidden>
        @if ($event->card_image)
            <img class="own-card" data-a="zoom" src="{{ asset('storage/'.$event->card_image) }}" alt="Invitation : {{ $event->title }}">
        @endif

        @php $covers = $event->cover_photo ? [$event->cover_photo] : $event->photos(); @endphp
        <section class="hero">
            <div class="shots">
                @foreach ($covers as $path)
                    <img src="{{ asset('storage/'.$path) }}" alt="">
                @endforeach
            </div>
            <div class="over">
                <p class="script" data-a="up">{{ mb_strtolower($t['label']) }}</p>
                <p class="small" data-a="up">{{ $t['intro'] }}</p>
                <h1 data-a="zoom">{{ $people->isEmpty() ? $event->title : $people->pluck('first')->join(' & ') }}</h1>
                <p data-a="up"><i>{{ $t['invite'] }}</i></p>
                <p class="when" data-a="up">{{ ucfirst($event->starts_at->locale('fr')->translatedFormat('l j F Y')) }} à {{ $event->starts_at->format('H\hi') }}</p>
                <p class="small scroll">Faites défiler</p>
            </div>
        </section>

        <section class="save">
            <h2 data-a="zoom">{{ $t['save'] }}<small>{{ $t['sub'] }}</small></h2>
            @foreach ($months as $days)
                @php($first = $days->first()->copy()->startOfMonth())
                <div class="month" data-a="{{ $loop->odd ? 'left' : 'right' }}">
                    <h3>{{ ucfirst($first->locale('fr')->translatedFormat('F Y')) }}</h3>
                    <div class="grid">
                        @foreach (['D', 'L', 'M', 'M', 'J', 'V', 'S'] as $letter)
                            <b @class(['sunday' => $loop->first])>{{ $letter }}</b>
                        @endforeach
                        @for ($i = 0; $i < $first->dayOfWeek; $i++)
                            <span></span>
                        @endfor
                        @for ($d = 1; $d <= $first->daysInMonth; $d++)
                            <span @class(['marked' => $days->contains(fn ($x) => $x->day === $d)])>{{ $d }}</span>
                        @endfor
                    </div>
                    <ul class="legend">
                        @foreach ($ceremonies->filter(fn ($c) => $c['when']->isSameMonth($first)) as $c)
                            <li><b>{{ $c['when']->format('d') }}</b> {{ $c['title'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            @if ($event->contacts)
                <div class="infoline" data-a="up">
                    <h3>Infoline</h3>
                    @foreach (explode(',', $event->contacts) as $number)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $number) }}">{{ trim($number) }}</a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="details">
            <h2 class="part" data-a="zoom">{{ $event->type === 'deuil' ? 'Le recueillement' : 'Le grand jour' }}</h2>
            <div class="families">
                @foreach ($people as $p)
                    <div data-a="{{ $loop->first ? 'left' : 'right' }}">
                        @if ($p['family'])
                            <p>Les familles<br><b>{{ $p['family'] }}</b></p>
                        @endif
                        <strong>{{ $p['first'] }}</strong>
                        <span>{{ $p['last'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="panels">
            @foreach ($ceremonies as $ceremony)
                <div class="ceremony" data-a="{{ $loop->odd ? 'left' : 'right' }}">
                    <h3>{{ $ceremony['title'] }}</h3>
                    <p class="day">{{ $ceremony['when']->locale('fr')->translatedFormat('l') }} <big>{{ $ceremony['when']->format('d') }}</big> {{ $ceremony['when']->locale('fr')->translatedFormat('F') }}</p>
                    <p>{{ $ceremony['place'] ?? '' }}</p>
                    @if (filled($ceremony['place'] ?? null))
                        <a class="pill" target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($ceremony['place']) }}">Voir l’itinéraire</a>
                    @endif
                    <span class="hour">{{ $ceremony['when']->format('H\hi') }}</span>
                </div>
            @endforeach
            </div>

            @if ($ceremonies->isEmpty())
                <p data-a="up">{{ $event->starts_at->locale('fr')->translatedFormat('l j F Y') }} à {{ $event->starts_at->format('H\hi') }}<br>{{ $event->location }}</p>
            @endif
            @if ($decor('alliances.png'))
                <img class="wide" data-a="zoom" src="{{ $decor('alliances.png') }}" alt="">
            @endif
            @foreach (['' => $event->story, 'Programme' => $event->program, 'Tenue souhaitée' => $event->dress_code] as $label => $value)
                @if ($value)
                    <p class="info" data-a="up"><b>{{ $label }}</b>{{ $value }}</p>
                @endif
            @endforeach
        </section>

        <p>{{ $guest ? $guest->first_name.' '.$guest->last_name.' : '.$t['wait'] : $t['wait'] }}</p>
        <div class="count" id="count" data-date="{{ $event->starts_at->toIso8601String() }}">
            <div><b>0</b>jours</div><div><b>0</b>heures</div><div><b>0</b>min</div><div><b>0</b>s</div>
        </div>

        <p data-a="up"><a class="pill" target="_blank" href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode($event->title) }}&dates={{ $event->starts_at->copy()->utc()->format('Ymd\THis\Z') }}/{{ $event->starts_at->copy()->addHours(3)->utc()->format('Ymd\THis\Z') }}&location={{ urlencode($event->location) }}">Ajouter à mon agenda</a></p>

        <h2 class="part" data-a="zoom">{{ $event->type === 'deuil' ? 'Votre présence' : 'Serez-vous là ?' }}</h2>
        @if ($event->rsvp_deadline)
            <p data-a="up">Réponse attendue avant le {{ $event->rsvp_deadline->locale('fr')->translatedFormat('j F Y') }}</p>
        @endif

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach

            @unless ($guest)
                <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Nom" aria-label="Nom" required>
                <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="Prénom" aria-label="Prénom" required>
            @endunless

            <label class="photo">
                <img class="preview" id="preview" alt="" hidden>
                <span>Ajoutez votre photo pour votre badge</span>
                <input type="file" name="photo" id="photo" accept="image/*" required>
            </label>

            <button class="send">Je confirme ma présence</button>
        </form>

        @if ($covers)
            <figure class="finale" data-a="zoom">
                <img src="{{ asset('storage/'.$covers[0]) }}" alt="">
                <figcaption>{{ $event->honorees() }}<small>{{ $t['wait'] }}</small></figcaption>
            </figure>
        @endif
    </main>

    <script>
        const env = document.getElementById('env');
        const showCard = () => {
            document.getElementById('intro').hidden = true;
            document.getElementById('card').hidden = false;
            window.scrollTo(0, 0);
        };
        const confetti = () => {
            for (let i = 0; i < 60; i++) {
                const c = document.createElement('i');
                c.className = 'confetti';
                c.style.cssText = `--x:${Math.random() * 100 - 50}vw;--y:${Math.random() * 90 - 55}vh;background:var(${i % 2 ? '--accent' : '--gold'});animation-delay:${Math.random() * .3}s`;
                document.body.appendChild(c);
                setTimeout(() => c.remove(), 2600);
            }
        };
        env.addEventListener('click', () => {
            env.classList.add('open');
            env.disabled = true;
            if (@json($t['party'])) setTimeout(confetti, 900);
            setTimeout(() => document.getElementById('intro').classList.add('leave'), 2800);
            setTimeout(showCard, 3500);
        });
        @if ($errors->any())
            showCard();
        @endif

        const count = document.getElementById('count');
        const tick = () => {
            let s = Math.max(0, Math.floor((new Date(count.dataset.date) - Date.now()) / 1000));
            const values = [Math.floor(s / 86400), Math.floor(s / 3600) % 24, Math.floor(s / 60) % 60, s % 60];
            count.querySelectorAll('b').forEach((b, i) => b.textContent = values[i]);
        };
        tick();
        setInterval(tick, 1000);

        // Aperçu et réduction de la photo (les photos de téléphone dépassent souvent 2 Mo)
        const photo = document.getElementById('photo');
        photo.addEventListener('change', async () => {
            let file = photo.files[0];
            if (!file) return;
            try {
                const bmp = await createImageBitmap(file);
                const scale = Math.min(1, 1000 / Math.max(bmp.width, bmp.height));
                const canvas = document.createElement('canvas');
                canvas.width = bmp.width * scale;
                canvas.height = bmp.height * scale;
                canvas.getContext('2d').drawImage(bmp, 0, 0, canvas.width, canvas.height);
                const blob = await new Promise(ok => canvas.toBlob(ok, 'image/jpeg', 0.85));
                const data = new DataTransfer();
                data.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
                photo.files = data.files;
                file = data.files[0];
            } catch (e) {
                // Si la réduction échoue, on garde la photo d'origine
            }
            const preview = document.getElementById('preview');
            preview.src = URL.createObjectURL(file);
            preview.hidden = false;
        });

        for (let i = 0; i < @json($t['shape'] ? 14 : 0); i++) {
            const h = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            h.setAttribute('class', 'fall');
            h.setAttribute('aria-hidden', 'true');
            const size = 12 + Math.random() * 14;
            h.setAttribute('width', size);
            h.setAttribute('height', size);
            h.innerHTML = '<use href="#heart"/>';
            h.style.cssText = `left:${Math.random() * 95}%;animation-duration:${8 + Math.random() * 8}s;animation-delay:-${Math.random() * 16}s`;
            document.body.appendChild(h);
        }
    </script>
    <script>
        // Chaque partie de l'invitation entre en scène quand elle arrive à l'écran
        const parts = [...document.querySelectorAll('#card [data-a], #card > p, #count, #card form > :not([type=hidden])')];
        parts.forEach(el => {
            el.classList.add('anim');
            if (el.dataset.a) el.classList.add(el.dataset.a);
        });
        let queue = 0;
        const watcher = new IntersectionObserver(entries => {
            entries.filter(e => e.isIntersecting).forEach(e => {
                watcher.unobserve(e.target);
                setTimeout(() => {
                    e.target.classList.add('show');
                    queue--;
                }, Math.min(queue++, 4) * 200);
            });
        });
        parts.forEach(el => watcher.observe(el));
    </script>
    <script>
        // Sécurité : aucune information ne doit rester invisible
        env.addEventListener('click', () => setTimeout(() => {
            document.querySelectorAll('#card .anim').forEach(el => el.classList.add('show'));
        }, 7000));
        @if ($errors->any())
            setTimeout(() => document.querySelectorAll('#card .anim').forEach(el => el.classList.add('show')), 1500);
        @endif
    </script>
    <script>
        // Bouquets (ou ballons) et éclats dorés, dessinés selon le type d'événement
        (() => {
            const type = @json($event->type);
            if (['tpl-royal', 'tpl-moderne', 'tpl-pagne'].some(c => document.body.classList.contains(c)) || document.body.dataset.flowers === '0') return;
            const flower = (x, y, r, color) => {
                let petals = '';
                for (let i = 0; i < 7; i++) {
                    petals += `<ellipse cx="${x}" cy="${y - r * .6}" rx="${r * .45}" ry="${r * .7}" fill="${color}" opacity=".88" transform="rotate(${i * 51.4} ${x} ${y})"/>`;
                }
                return petals + `<circle cx="${x}" cy="${y}" r="${r * .28}" fill="#e3b355"/>`;
            };
            const leaf = (x, y, a) => `<ellipse cx="${x}" cy="${y}" rx="8" ry="24" fill="#7d9b76" transform="rotate(${a} ${x} ${y})"/>`;
            const balloon = (x, y, color) => `<path d="M${x} ${y + 22}q-8 25 4 50" fill="none" stroke="#999"/><ellipse cx="${x}" cy="${y}" rx="18" ry="23" fill="${color}"/>`;
            const main = type === 'deuil' ? '#ececef' : 'var(--accent)';
            const soft = type === 'deuil' ? '#cfcfd6' : '#f3c1c6';
            const art = type === 'anniversaire'
                ? balloon(55, 45, 'var(--accent)') + balloon(100, 35, '#f4b400') + balloon(85, 75, 'var(--main)')
                : leaf(40, 40, -60) + leaf(115, 108, -20) + leaf(62, 82, -45) + leaf(130, 30, 40)
                    + flower(100, 48, 30, main) + flower(62, 34, 21, soft) + flower(120, 88, 20, soft);
            document.querySelectorAll('.arch').forEach(box => ['a', 'b'].forEach(side => {
                box.insertAdjacentHTML('beforeend', `<svg class="bouquet ${side}" viewBox="0 0 150 150" aria-hidden="true">${art}</svg>`);
            }));
            for (let i = 0; i < 22; i++) {
                const s = document.createElement('i');
                s.className = 'spark';
                s.style.cssText = `left:${Math.random() * 100}%;top:${Math.random() * 100}%;animation-duration:${3 + Math.random() * 4}s;animation-delay:-${Math.random() * 6}s`;
                document.body.appendChild(s);
            }
        })();
    </script>
</body>
</html>
