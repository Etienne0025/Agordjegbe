        const data = @json($data);
        const canvas = document.getElementById('video');
        const ctx = canvas.getContext('2d');
        const load = src => new Promise(ok => { const i = new Image(); i.onload = () => ok(i); i.onerror = () => ok(null); i.src = src; });
        const photos = (await Promise.all(data.photos.map(load))).filter(Boolean);
        await Promise.all([document.fonts.load('600 60px "Cormorant Garamond"'), document.fonts.load('90px "Great Vibes"'), document.fonts.load('italic 600 72px "Playfair Display"')]).catch(() => {});

        const serif = size => `600 ${size}px "Cormorant Garamond", serif`;
        const ease = x => 1 - Math.pow(1 - Math.min(Math.max(x, 0), 1), 3);
        const text = (value, y, font, color, line = 70) => {
            ctx.font = font; ctx.fillStyle = color; ctx.textAlign = 'center';
            let row = '';
            for (const word of String(value).split(' ')) {
                if (row && ctx.measureText(row + ' ' + word).width > 600) { ctx.fillText(row, 360, y); y += line; row = word; }
                else row = row ? row + ' ' + word : word;
            }
            ctx.fillText(row, 360, y, 640);
            return y + line;
        };
        const shape = (color, points) => {
            ctx.fillStyle = color; ctx.beginPath();
            points.forEach(([x, y], i) => i ? ctx.lineTo(x, y) : ctx.moveTo(x, y));
            ctx.fill();
        };
        const sheet = () => {
            ctx.fillStyle = '#fffdf8'; ctx.fillRect(50, 90, 620, 1100);
            ctx.strokeStyle = data.accent; ctx.lineWidth = 3; ctx.strokeRect(70, 110, 580, 1060);
        };

        const cover = data.cover ? await load(data.cover) : null;
        const sober = data.type === 'deuil';
        const gold = sober ? '#8c8c93' : '#c2a05a';

        // Image qui remplit une zone, avec un léger zoom
        const fill = (img, x, y, w, h, zoom = 1) => {
            const scale = Math.max(w / img.width, h / img.height) * zoom;
            ctx.save(); ctx.beginPath(); ctx.rect(x, y, w, h); ctx.clip();
            ctx.drawImage(img, x + (w - img.width * scale) / 2, y + (h - img.height * scale) / 2, img.width * scale, img.height * scale);
            ctx.restore();
        };
        const picture = (t, gray) => {
            ctx.save();
            if (gray) ctx.filter = 'grayscale(1)';
            const list = cover ? [cover] : photos;
            if (list.length) list.forEach((img, i) => fill(img, i * 720 / list.length, 0, 720 / list.length, 1280, 1 + t * .02));
            else { ctx.fillStyle = data.main; ctx.fillRect(0, 0, 720, 1280); }
            ctx.restore();
        };
        const shade = (from, color) => {
            const g = ctx.createLinearGradient(0, from, 0, 1280);
            g.addColorStop(0, 'rgba(255,253,248,0)'); g.addColorStop(.35, color); g.addColorStop(1, color);
            ctx.fillStyle = g; ctx.fillRect(0, from, 720, 1280 - from);
        };
        const para = (value, x, y, font, color, width = 460, line = 38) => {
            ctx.font = font; ctx.fillStyle = color; ctx.textAlign = 'left';
            let row = '';
            for (const word of String(value).split(/\s+/)) {
                if (row && ctx.measureText(row + ' ' + word).width > width) { ctx.fillText(row, x, y); y += line; row = word; }
                else row = row ? row + ' ' + word : word;
            }
            ctx.fillText(row, x, y, width);
            ctx.textAlign = 'center';
            return y + line;
        };
        const rings = (x, y, r) => {
            ctx.strokeStyle = gold; ctx.lineWidth = r / 6;
            [-1, 1].forEach(side => { ctx.beginPath(); ctx.arc(x + side * r * .6, y, r, 0, Math.PI * 2); ctx.stroke(); });
        };
        const paper = title => {
            ctx.fillStyle = sober ? '#ececee' : '#faf6ee'; ctx.fillRect(0, 0, 720, 1280);
            ctx.strokeStyle = gold; ctx.lineWidth = 3; ctx.strokeRect(34, 34, 652, 1212);
            text(title, 170, '84px "Great Vibes", cursive', '#2b2420', 90);
        };

        // 1. L'enveloppe kraft s'ouvre comme un rideau
        const envelope = t => {
            picture(0, true);
            const open = ease((t - 1.8) / 1.6);
            const flap = (color, points, dx, dy) => shape(color, points.map(([x, y]) => [x + dx * open, y + dy * open]));
            flap(sober ? '#8f9096' : data.type === 'anniversaire' ? '#f4b6c8' : '#c2a17a', [[0, 0], [360, 640], [0, 1280]], -760, 0);
            flap(sober ? '#85868c' : data.type === 'anniversaire' ? '#eea7bd' : '#b8966e', [[720, 0], [360, 640], [720, 1280]], 760, 0);
            flap(sober ? '#9a9ba1' : data.type === 'anniversaire' ? '#f8c9d6' : '#cdae88', [[0, 1280], [360, 600], [720, 1280]], 0, 760);
            flap(sober ? '#a4a5ab' : data.type === 'anniversaire' ? '#fbd8e1' : '#d5b892', [[0, 0], [720, 0], [360, 690]], 0, -760);
            if (t < 1.8) {
                const r = 92 + Math.sin(t * 6) * 4;
                disc(360, 668, r, r, sober ? '#55565c' : '#a8823c');
                disc(360, 668, r - 16, r - 16, sober ? '#66676d' : '#bd9750');
                text(data.theme.seal, 692, serif(64), '#fff');
                text('Ouvrez', 850, serif(36), '#3b2a18');
                if (data.guest) { box(110, 190, 500, 90, 'rgba(255,250,240,.9)'); text('Pour ' + data.guest, 250, serif(44), '#3b2a18'); }
            }
        };

        // 2. La grande photo et les noms
        const opening = t => {
            picture(t, true);
            shade(560, sober ? '#ececee' : '#fffdf8');
            ctx.globalAlpha *= ease((t - .4) / 1);
            text(data.theme.label.toLowerCase(), 850, '74px "Great Vibes", cursive', '#1d1b19', 80);
            text(data.theme.intro, 915, serif(30), '#4a443c', 38);
            const y = text(data.names, 1010, 'italic 600 58px "Playfair Display", serif', data.accent, 70);
            text(data.day, y + 30, serif(32), '#1d1b19', 42);
        };

        // 3. La ligne du temps des cérémonies
        const timeline = t => {
            paper(sober ? 'Le recueillement' : 'Le grand jour');
            const step = Math.min(200, 900 / data.ceremonies.length);
            box(132, 270, 3, step * data.ceremonies.length * ease(t / 2), gold);
            data.ceremonies.forEach((c, i) => {
                const show = ease((t - .5 - i * .6) / .7);
                if (!show) return;
                ctx.save(); ctx.globalAlpha *= show; ctx.translate(60 * (1 - show), 0);
                const y = 290 + i * step;
                disc(133, y, 17, 17, gold); disc(133, y, 7, 7, '#fff');
                let next = para(c.title, 185, y, serif(36), data.accent, 470);
                next = para(c.date, 185, next - 4, serif(26), '#2b2420', 470, 30);
                if (step > 130) para(c.place, 185, next, serif(24), '#6b6257', 470, 28);
                ctx.restore();
            });
        };

        // 4. Les détails
        const blocks = [['Tenue souhaitée', data.dress], ['Un mot', data.story], ['Infoline', data.contacts]].filter(b => b[1]);
        const details = t => {
            paper('Tous les détails');
            let y = 320;
            blocks.forEach(([title, value], i) => {
                ctx.save(); ctx.globalAlpha *= ease((t - i * .6) / .8);
                disc(100, y - 12, 9, 9, gold);
                y = para(title, 135, y, serif(40), data.accent, 480, 48);
                y = para(value.slice(0, 240), 135, y, serif(30), '#3b352b', 480, 40) + 50;
                ctx.restore();
            });
        };

        // 5. La réponse attendue
        const rsvp = t => {
            paper(sober ? 'Votre présence' : 'Serez-vous là ?');
            ctx.globalAlpha *= ease(t / .8);
            let y = text(sober ? data.theme.wait : 'Confirmez votre présence', 420, serif(52), data.accent, 62);
            if (data.deadline) y = text('avant le ' + data.deadline, y + 20, `italic ${serif(36)}`, '#3b352b', 46);
            if (data.contacts) text(data.contacts, y + 60, serif(34), '#3b352b', 44);
        };

        // 6. La photo finale
        const finale = t => {
            picture(t, sober);
            shade(850, sober ? 'rgba(20,20,24,.85)' : 'rgba(40,25,15,.75)');
            ctx.globalAlpha *= ease(t / 1);
            if (data.type === 'mariage') rings(360, 1020, 34);
            const y = text(data.names, 1120, '76px "Great Vibes", cursive', '#fff', 84);
            text(data.theme.wait, y, serif(32), '#f3e6cc', 40);
        };

        const month = (m, top, t) => {
            text(m.label, top, serif(52), data.accent);
            const x = i => 360 + (i - 3) * 78;
            ctx.fillStyle = '#eee'; ctx.fillRect(87, top + 30, 546, 52);
            ['D', 'L', 'M', 'M', 'J', 'V', 'S'].forEach((letter, i) => {
                ctx.fillStyle = i ? '#333' : '#c00'; ctx.font = serif(30); ctx.fillText(letter, x(i), top + 66);
            });
            for (let d = 1; d <= m.count; d++) {
                const cell = m.offset + d - 1;
                const cx = x(cell % 7), cy = top + 130 + Math.floor(cell / 7) * 58;
                const marked = m.marked.includes(d);
                if (marked) {
                    const beat = 1 + Math.sin(t * 7) * .12;
                    ctx.fillStyle = data.accent; ctx.font = `${Math.round(74 * beat)}px serif`;
                    ctx.fillText(data.theme.mark, cx, cy + 16);
                }
                ctx.fillStyle = marked ? '#fff' : '#2b2420'; ctx.font = serif(30);
                ctx.fillText(d, cx, cy);
            }
        };

        // Deux mois au maximum par écran
        const calendar = (pair, t) => {
            sheet();
            ctx.globalAlpha = ease(t / .8);
            text(`${data.theme.save} ${data.theme.sub}`, 190, '70px "Great Vibes", cursive', data.accent, 76);
            pair.forEach((m, i) => month(m, pair.length > 1 ? 280 + i * 460 : 450, t));
            ctx.globalAlpha = 1;
        };
        const pages = [];
        for (let i = 0; i < data.months.length; i += 2) pages.push(data.months.slice(i, i + 2));

        const scenes = [[3.6, envelope], [5, opening], [Math.max(5, 1.5 + data.ceremonies.length * 1.2), timeline],
            ...pages.map(p => [4, t => calendar(p, t)]), ...(blocks.length ? [[4.5, details]] : []), [4, rsvp], [4.5, finale]];
        // ===== Style pastel des anniversaires =====
        if (data.type === 'anniversaire') {
            const cloud = (x, y, r, color) => {
                const g = ctx.createRadialGradient(x, y, 0, x, y, r);
                g.addColorStop(0, `rgba(${color},.75)`); g.addColorStop(1, `rgba(${color},0)`);
                ctx.fillStyle = g; ctx.fillRect(0, 0, 720, 1280);
            };
            const oval = (rx, ry, width) => { ctx.lineWidth = width; ctx.beginPath(); ctx.ellipse(360, 640, rx, ry, 0, 0, Math.PI * 2); ctx.stroke(); };
            const flower = (x, y, r) => {
                for (let i = 0; i < 5; i++) disc(x + Math.cos(i * 1.256) * r, y + Math.sin(i * 1.256) * r, r * .8, r * .8, '#ee9db4');
                disc(x, y, r * .6, r * .6, '#f7d774');
            };
            const bunch = time => [['rgba(244,143,177,.7)', 80, 930], ['rgba(129,212,250,.65)', 150, 895], ['rgba(165,214,167,.7)', 195, 965],
                ['rgba(206,147,216,.65)', 112, 995], ['rgba(255,204,128,.75)', 160, 1020]].forEach(([color, x, y]) => balloon(x, y, color, time));
            const page = (t, time) => {
                ctx.fillStyle = '#fbf3ee'; ctx.fillRect(0, 0, 720, 1280);
                cloud(560, 120, 480, '240,180,190'); cloud(80, 480, 420, '205,222,240');
                cloud(140, 1120, 450, '214,232,200'); cloud(650, 1000, 420, '236,200,232');
                ctx.strokeStyle = '#b39a6b'; oval(275, 420, 5); oval(255, 398, 2);
                [220, 1060].forEach((y, i) => {
                    ctx.lineWidth = 3;
                    [-1, 1].forEach(side => { ctx.beginPath(); ctx.arc(360 + side * 34, y + (i ? 10 : -10), 30, 0, Math.PI * 1.5); ctx.stroke(); });
                });
                [[640, 70, 13], [592, 130, 9], [668, 190, 11], [622, 262, 8], [678, 340, 10], [80, 1220, 11], [140, 1180, 8], [660, 1190, 12]]
                    .forEach(([x, y, r]) => flower(x, y, r * ease((t - .2) / 1)));
                bunch(time);
            };
            // Le texte s'écrit lettre par lettre
            const write = (value, y, font, color, t, start, line) =>
                text(String(value).slice(0, Math.max(0, Math.floor((t - start) * 18))), y, font, color, line);

            const hello = t => {
                page(t, t);
                write('Vous êtes', 470, serif(46), '#3b2b2b', t, .3);
                write('invité(e)', 590, '100px "Great Vibes", cursive', '#a4566e', t, 1);
                write(data.guest ? data.guest + ', à la fête' : 'à la fête', 700, serif(46), '#3b2b2b', t, 1.8);
            };
            const who = t => {
                page(t, t + 5);
                const flap = .75 + Math.sin(t * 5) * .25;
                [-1, 1].forEach(side => {
                    disc(360 + side * 60 * flap, 600, 62 * flap, 78, 'rgba(164,86,110,.28)');
                    disc(360 + side * 45 * flap, 690, 42 * flap, 48, 'rgba(164,86,110,.28)');
                });
                if (data.age) write(data.age + (data.age === 1 ? 'er' : 'e'), 440, serif(84), '#8a4a5c', t, .2);
                write('anniversaire', 540, '84px "Great Vibes", cursive', '#3b2b2b', t, .6);
                write('de', 630, serif(40), '#3b2b2b', t, 1.4);
                write(data.names, 760, serif(68), '#8a4a5c', t, 1.8, 76);
                if (photos[0]) {
                    ctx.save(); ctx.globalAlpha *= ease((t - 2.6) / 1); ctx.beginPath(); ctx.arc(360, 950, 90, 0, Math.PI * 2); ctx.clip();
                    fill(photos[0], 270, 860, 180, 180); ctx.restore();
                }
            };
            const where = t => {
                page(t, t + 9);
                text('Joyeuse célébration', 130, '66px "Great Vibes", cursive', '#3b2b2b');
                // Guirlande
                ctx.strokeStyle = '#b39a6b'; ctx.lineWidth = 2; ctx.beginPath(); ctx.moveTo(150, 330); ctx.quadraticCurveTo(360, 420, 570, 330); ctx.stroke();
                ['#f48fb1', '#81d4fa', '#ffcc80', '#ce93d8', '#a5d6a7', '#f48fb1', '#81d4fa'].forEach((color, i) => {
                    const k = (i + .5) / 7, x = 150 + 420 * k, y = 330 + 180 * k * (1 - k);
                    disc(x, y + 24, 13, 20, color);
                });
                let y = write(data.ceremonies[0].date, 490, serif(36), '#3b2b2b', t, .3, 46);
                y = write(data.ceremonies[0].place, y + 30, serif(34), '#3b2b2b', t, 1.6, 44);
                if (data.contacts) y = write('Contact : ' + data.contacts, y + 30, serif(30), '#3b2b2b', t, 2.6, 40);
                if (data.dress) write('Tenue : ' + data.dress, Math.max(y + 40, 900), serif(32), '#8a4a5c', t, 3.4, 42);
            };
            scenes.length = 0;
            scenes.push([3.6, envelope], [4, hello], [5.5, who], [7, where]);
        }

        // ===== Style bois gravé des baptêmes =====
        if (data.type === 'bapteme') {
            const nature = time => {
                const g = ctx.createLinearGradient(0, 0, 0, 1280);
                g.addColorStop(0, '#9cc7ec'); g.addColorStop(.55, '#e8f1dc'); g.addColorStop(1, '#6f8f5a');
                ctx.fillStyle = g; ctx.fillRect(0, 0, 720, 1280);
                [[90, 520, 110], [640, 430, 140], [560, 640, 90], [160, 680, 80], [330, 560, 60]].forEach(([x, y, r], i) =>
                    disc(x + Math.sin(time * .5 + i) * 10, y, r, r, 'rgba(110,150,90,.28)'));
            };
            // Rondin qui sert de socle
            const stump = () => {
                box(110, 1060, 500, 130, '#6b4526');
                for (let x = 130; x < 600; x += 38) box(x, 1070, 8, 120, '#54351c');
                disc(360, 1060, 250, 62, '#e3bd87');
                ctx.strokeStyle = '#b98a55'; ctx.lineWidth = 3;
                [200, 150, 100, 50].forEach(r => { ctx.beginPath(); ctx.ellipse(360, 1060, r, r / 4, 0, 0, Math.PI * 2); ctx.stroke(); });
            };
            const wood = path => {
                ctx.save(); ctx.beginPath(); path(); ctx.shadowColor = 'rgba(0,0,0,.35)'; ctx.shadowBlur = 24; ctx.shadowOffsetY = 14;
                ctx.fillStyle = '#e8c291'; ctx.fill(); ctx.shadowColor = 'transparent'; ctx.clip();
                ctx.strokeStyle = 'rgba(150,100,55,.25)'; ctx.lineWidth = 3;
                for (let y = 100; y < 1100; y += 34) { ctx.beginPath(); ctx.moveTo(40, y); ctx.bezierCurveTo(240, y - 14, 470, y + 18, 680, y); ctx.stroke(); }
                ctx.restore();
            };
            // Texte gravé : un reflet clair sous l'écriture brune
            const carve = (value, y, font, line) => { text(value, y + 2, font, 'rgba(255,245,225,.8)', line); return text(value, y, font, '#6a3716', line); };
            const branch = (cx, cy, r, from, to) => {
                ctx.strokeStyle = '#6a3716'; ctx.lineWidth = 4; ctx.beginPath(); ctx.arc(cx, cy, r, from, to); ctx.stroke();
                for (let a = from + .15; a < to; a += .28) {
                    ctx.save(); ctx.translate(cx + Math.cos(a) * r, cy + Math.sin(a) * r); ctx.rotate(a);
                    disc(14, 6, 8, 18, '#7f9c6a'); disc(-14, 6, 8, 18, '#93ad7c'); ctx.restore();
                }
            };
            const stage = (t, time, round) => {
                nature(time); stump();
                ctx.save(); ctx.translate(0, 60 * (1 - ease(t / .9)));
                if (round) { wood(() => ctx.arc(360, 690, 300, 0, Math.PI * 2)); branch(360, 690, 268, 2.2, 4.1); branch(360, 690, 268, -.9, 1); }
                else wood(() => ctx.roundRect(60, 240, 600, 760, 36));
            };

            const hello = t => {
                stage(t, t, true);
                carve('Un jour', 570, '96px "Great Vibes", cursive');
                carve('de grâce', 680, '96px "Great Vibes", cursive');
                carve(data.guest ? 'pour vous, ' + data.guest : 'à partager avec vous', 780, serif(34), 40);
                ctx.restore();
            };
            const who = t => {
                stage(t, t + 4, false);
                carve('Baptême', 360, '110px "Great Vibes", cursive');
                let y = carve('de ' + data.names, 460, serif(52), 60);
                if (photos[0]) {
                    ctx.save(); ctx.beginPath(); ctx.arc(360, y + 175, 140, 0, Math.PI * 2); ctx.clip();
                    fill(photos[0], 220, y + 35, 280, 280); ctx.restore();
                    ctx.strokeStyle = '#6a3716'; ctx.lineWidth = 6; ctx.beginPath(); ctx.arc(360, y + 175, 140, 0, Math.PI * 2); ctx.stroke();
                } else {
                    emblems.bapteme(t);
                }
                ctx.restore();
            };
            const where = t => {
                stage(t, t + 9, false);
                let y = carve('Rendez-vous', 350, '84px "Great Vibes", cursive') + 10;
                data.ceremonies.slice(0, 3).forEach((c, i) => {
                    ctx.save(); ctx.globalAlpha *= ease((t - .5 - i * .7) / .7);
                    y = carve(c.title, y, serif(40), 44);
                    y = carve(c.date, y, serif(28), 34);
                    y = carve(c.place, y, serif(28), 34) + 30;
                    ctx.restore();
                });
                if (data.contacts && y < 940) carve('Contact : ' + data.contacts, y, serif(26), 32);
                ctx.restore();
            };
            scenes.length = 0;
            scenes.push([3.6, envelope], [4, hello], [5, who], [7, where]);
        }

        const total = scenes.reduce((sum, s) => sum + s[0], 0);
        const drops = Array.from({ length: 30 }, () => [Math.random() * 720, Math.random() * 1280, 4 + Math.random() * 7, 40 + Math.random() * 70]);

        // ----- Images propres à chaque type d'événement (centrées en x, y) -----
        const disc = (x, y, rx, ry, color) => { ctx.fillStyle = color; ctx.beginPath(); ctx.ellipse(x, y, rx, ry, 0, 0, Math.PI * 2); ctx.fill(); };
        const box = (x, y, w, h, color) => { ctx.fillStyle = color; ctx.fillRect(x, y, w, h); };
        const candle = (x, y, h, color, time) => {
            box(x - 7, y - h, 14, h, color);
            const f = Math.sin(time * 14 + x) * 2;
            disc(x, y - h - 18, 16, 22, 'rgba(255,190,60,.3)');
            disc(x + f / 2, y - h - 15, 7, 14 + f, '#ffae1a');
            disc(x, y - h - 11, 3, 7, '#fff3b0');
        };
        const balloon = (x, y, color, time) => {
            const dy = Math.sin(time * 2 + x) * 8;
            ctx.strokeStyle = '#999'; ctx.lineWidth = 2; ctx.beginPath(); ctx.moveTo(x, y + dy + 36); ctx.quadraticCurveTo(x - 14, y + dy + 65, x, y + dy + 95); ctx.stroke();
            disc(x, y + dy, 30, 38, color);
            disc(x - 10, y + dy - 13, 6, 10, 'rgba(255,255,255,.55)');
        };
        const lily = (x, y, angle) => {
            for (let i = 0; i < 6; i++) {
                ctx.save(); ctx.translate(x, y); ctx.rotate(angle + i * Math.PI / 3);
                ctx.fillStyle = '#fdfdfb'; ctx.strokeStyle = '#a9a9b0'; ctx.lineWidth = 2;
                ctx.beginPath(); ctx.ellipse(0, -27, 12, 30, 0, 0, Math.PI * 2); ctx.fill(); ctx.stroke(); ctx.restore();
            }
            disc(x, y, 8, 8, '#c9b458');
        };

        const emblems = {
            anniversaire: time => {
                balloon(130, 1060, data.accent, time); balloon(590, 1045, '#f4b400', time);
                disc(360, 1170, 140, 14, '#d9d2c5');
                box(250, 1095, 220, 72, data.main); box(285, 1040, 150, 55, data.accent);
                for (let i = 0; i < 8; i++) disc(264 + i * 27.5, 1097, 14, 10, '#fff');
                for (let i = 0; i < 5; i++) disc(298 + i * 31, 1042, 16, 9, '#fff');
                [310, 360, 410].forEach(x => candle(x, 1036, 40, '#f4b400', time));
            },
            deuil: time => {
                ctx.strokeStyle = '#111'; ctx.lineWidth = 16; ctx.lineCap = 'round';
                ctx.beginPath(); ctx.moveTo(335, 1170); ctx.bezierCurveTo(420, 1080, 400, 1020, 360, 1020); ctx.bezierCurveTo(320, 1020, 300, 1080, 385, 1170); ctx.stroke();
                lily(190, 1105, time * .08); lily(530, 1105, -time * .08);
                candle(105, 1170, 90, '#e9e5d8', time); candle(615, 1170, 90, '#e9e5d8', time);
            },
            bapteme: time => {
                const x = 360 + Math.sin(time * 1.3) * 90, y = 1085 + Math.sin(time * 2.6) * 14, flap = Math.sin(time * 9) * 22;
                ctx.strokeStyle = data.accent; ctx.lineWidth = 3; ctx.fillStyle = '#fff';
                ctx.beginPath(); ctx.ellipse(x, y, 52, 24, 0, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(x - 20, y - 8); ctx.quadraticCurveTo(x - 5, y - 75 - flap, x + 40, y - 62 - flap); ctx.lineTo(x + 20, y - 6); ctx.closePath(); ctx.fill(); ctx.stroke();
                disc(x + 52, y - 14, 16, 15, '#fff'); disc(x + 57, y - 17, 3, 3, '#333');
                shape('#f4a300', [[x + 66, y - 14], [x + 82, y - 8], [x + 65, y - 6]]);
                shape('#fff', [[x - 45, y], [x - 92, y - 20], [x - 88, y + 16]]);
                [120, 600].forEach(px => candle(px, 1170, 80, '#fff', time));
            },
            mariage: time => {
                ctx.strokeStyle = '#d4a93c'; ctx.lineWidth = 12;
                [325, 395].forEach(x => { ctx.beginPath(); ctx.arc(x, 1100, 55, 0, Math.PI * 2); ctx.stroke(); });
                disc(325, 1042, 10 + Math.sin(time * 6) * 2, 12, '#e8f6ff');
                lily(170, 1110, .3); lily(550, 1110, -.3);
            },
            autre: time => ['#d4a93c', data.accent, '#d4a93c'].forEach((color, i) => {
                const r = 26 + Math.sin(time * 4 + i) * 5, x = 240 + i * 120, y = 1100;
                shape(color, Array.from({ length: 10 }, (_, k) => {
                    const a = k * Math.PI / 5 - Math.PI / 2, d = k % 2 ? r / 2.3 : r;
                    return [x + Math.cos(a) * d, y + Math.sin(a) * d];
                }));
            }),
        };

        const draw = time => {
            ctx.fillStyle = data.theme.party ? '#efe6d4' : '#1f2126';
            ctx.fillRect(0, 0, 720, 1280);
            let t = time;
            for (const [length, scene] of scenes) {
                if (t < length) {
                    // Fondu entre deux écrans
                    ctx.save();
                    if (scene !== envelope) ctx.globalAlpha = ease(t / .7);
                    scene(t);
                    ctx.restore();
                    if (scene === envelope || scene === rsvp) (emblems[data.type] || emblems.autre)(time);
                    break;
                }
                t -= length;
            }
            if (data.theme.party) {
                ctx.fillStyle = data.accent; ctx.globalAlpha = .45;
                drops.forEach(([x, y, r, v]) => { ctx.beginPath(); ctx.arc(x, (y + v * time) % 1280, r, 0, Math.PI * 2); ctx.fill(); });
                ctx.globalAlpha = 1;
            }
        };
