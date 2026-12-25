/* Six Clues – Case File investigation room: evidence drive, dossier, red-string board, accusation. */
(() => {
  const C = window.CF; let D = C.data;
  const app = document.getElementById('cf-app');
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const nl = s => esc(s).replace(/\n/g, '<br>');
  const api = async (action, data = {}) => {
    const f = new FormData(); f.append('csrf', C.csrf); f.append('action', action);
    for (const [k, v] of Object.entries(data)) f.append(k, v);
    const r = await fetch('/case-files/' + C.slug + '/api', { method: 'POST', body: f, credentials: 'same-origin' });
    const j = await r.json().catch(() => ({ error: 'Network error' }));
    if (j.data) { D = j.data; if (j.teamNames) C.teamNames = j.teamNames; }
    return j;
  };
  let tab = location.hash.slice(1) || 'drive', folder = D.folders[0].id;
  const susName = id => (D.suspects.find(s => s.id === id) || {}).name || id;

  // ---------------- board state ----------------
  const defaultBoard = () => {
    const cards = [{ id: 'c-victim', ref: 'victim', x: 460, y: 30 }];
    D.suspects.forEach((s, i) => cards.push({ id: 'c-' + s.id, ref: 'suspect-' + s.id, x: 40 + i * 215, y: 360 }));
    return { cards, links: [] };
  };
  let B = D.board || defaultBoard(), saveT = null, dragging = false, linkFrom = null;
  const saveBoard = () => { clearTimeout(saveT); saveT = setTimeout(async () => { const j = await api('board', { board: JSON.stringify(B) }); if (j.rev) D.rev = j.rev; }, 700); };

  // ---------------- shell ----------------
  function render() {
    const hintsUsed = Object.values(D.hintsUsed || {}).reduce((a, b) => a + (+b || 0), 0);
    app.innerHTML = `<header class="cf-top"><div><span class="cf-no">${esc(C.caseNo)}</span> <b>${esc(C.title)}</b></div>
      <div class="cf-team">👥 ${C.teamNames.map(esc).join(', ')} <button class="cf-link" id="inv">Invite your team</button></div>
      <div class="cf-stat">${D.solved ? '✅ Solved · score ' + D.score : D.gaveUp ? 'Case revealed' : 'Hints ' + hintsUsed + ' · wrong accusations ' + D.attempts}</div></header>
      <nav class="cf-tabs">${[['drive', '💾 Evidence drive'], ['dossier', '📁 Dossier'], ['board', '🧵 Board'], ['hints', '💡 Hints'], ['accuse', '⚖️ Accuse']].map(([k, l]) => `<button data-tab="${k}" class="${tab === k ? 'on' : ''}">${l}</button>`).join('')}</nav>
      <main class="cf-main" id="cfm"></main><div class="cf-modal" id="modal" hidden></div>`;
    app.querySelectorAll('[data-tab]').forEach(b => b.onclick = () => { tab = b.dataset.tab; location.hash = tab; render(); });
    app.querySelector('#inv').onclick = invite;
    ({ drive, dossier, board, hints, accuse })[tab]();
  }
  function invite() {
    const url = location.origin + '/case-files/' + C.slug + '/join/' + C.team;
    modal(`<h2>Investigate together</h2><p>Send this link to your team. Everyone who opens it (and signs in) shares this drive, the board, the hints and the accusation.</p><p class="cf-copy"><input readonly value="${esc(url)}"> <button class="btn btn-small" id="cp">Copy</button></p><p class="small">Share it only with people you play with – they will see everything you have unlocked.</p>`);
    document.getElementById('cp').onclick = () => navigator.clipboard && navigator.clipboard.writeText(url).then(() => document.getElementById('cp').textContent = 'Copied!');
  }

  // ---------------- evidence drive ----------------
  function drive() {
    const m = document.getElementById('cfm'), f = D.folders.find(x => x.id === folder) || D.folders[0];
    m.innerHTML = `<div class="cf-drive"><aside>${D.folders.map(x => `<button data-f="${x.id}" class="${x.id === f.id ? 'on' : ''}">${x.locked ? '🔒' : '📂'} ${esc(x.title)}</button>`).join('')}</aside><section id="fv"></section></div>`;
    m.querySelectorAll('[data-f]').forEach(b => b.onclick = () => { folder = b.dataset.f; drive(); });
    const v = m.querySelector('#fv');
    if (f.locked && f.note) {
      const evs = Object.entries(D.items).filter(([k, x]) => x.type !== 'interrogation').sort((x, y) => String(x[1].title || x[0]).localeCompare(String(y[1].title || y[0])));
      v.innerHTML = `<div class="cf-lock cf-note"><div class="cf-lock-ic">🗂</div><p class="cf-seal-k">CASE NOTE – ${esc(f.lockTitle)}</p><h2>${esc(f.note.q)}</h2><p class="small">${esc(f.prompt)}</p>
<form id="nf"><div class="cf-opts">${f.note.options.map((o, i) => `<label><input type="radio" name="c" value="${i}" required> ${esc(o)}</label>`).join('')}</div>
<p><b>${esc(f.note.why)}</b><br><select name="ev" class="cf-ev" required><option value="">– choose a document –</option>${evs.map(([k, x]) => `<option value="${esc(k)}">${esc(x.title || k)}</option>`).join('')}</select></p>
<button class="btn">Submit case note</button></form><p id="lm" class="cf-err"></p><p class="small">Stuck? See 💡 Hints.</p></div>`;
      v.querySelector('#nf').onsubmit = async e => { e.preventDefault(); const j = await api('unlock', { lock: f.lock, choice: e.target.c.value, ev: e.target.ev.value });
        if (j.ok) { render(); modal(`<h2>🔓 ${esc(f.lockTitle)}</h2><p class="cf-big">${esc(j.msg)}</p>`); } else v.querySelector('#lm').textContent = j.msg || j.error; };
      return;
    } else if (f.locked) {
      v.innerHTML = `<div class="cf-lock"><div class="cf-lock-ic">🔒</div><h2>${esc(f.lockTitle)}</h2><p>${esc(f.prompt)}</p><form id="lf"><input name="a" autocomplete="off" required> <button class="btn">Unlock</button></form><p id="lm" class="cf-err"></p><p class="small">Stuck? See 💡 Hints.</p></div>`;
      v.querySelector('#lf').onsubmit = async e => { e.preventDefault(); const j = await api('unlock', { lock: f.lock, answer: e.target.a.value });
        if (j.ok) { render(); modal(`<h2>🔓 ${esc(f.lockTitle)}</h2><p class="cf-big">${esc(j.msg)}</p>`); } else v.querySelector('#lm').textContent = j.msg || j.error; };
      return;
    }
    v.innerHTML = `<h2>${esc(f.title)}</h2><div class="cf-files">${f.items.map(id => fileTile(id)).join('')}</div>`;
    v.querySelectorAll('[data-open]').forEach(b => b.onclick = () => openItem(b.dataset.open));
  }
  const thumbOf = it => it.img || it.poster || null;
  const iconOf = it => ({ table: '📊', ticket: '🧾', chat: '💬', email: '✉️', video: '🎞', statement: '🗣', letter: '📨', memo: '📄', catalogue: '📖', cloakroom: '🧥', floorplan: '🗺', plan: '🗺', interrogation: '🎙', photo: '📷', cctv: '📹', list: '🔬', notebook: '📓', receipt: '🧾', dossier: '🪪', post: '📱', newspaper: '📰', contract: '📜', tabloid: '🗞', guestlist: '🖊', invoice: '🧾' })[it.type] || '📄';
  function fileTile(id) {
    const it = D.items[id], t = thumbOf(it);
    return `<button class="cf-file" data-open="${id}">${t ? `<img src="${esc(t)}" alt="" loading="lazy">` : `<span class="cf-ico">${iconOf(it)}</span>`}<span>${esc(it.title)}</span></button>`;
  }

  // ---------------- dossier (envelopes) ----------------
  function dossier() {
    const m = document.getElementById('cfm'), all = Object.entries(D.items).filter(([, it]) => it.env && it.env !== 'drive');
    const env = (k, label, open) => `<section class="cf-env"><h2>Envelope ${k} <small>${label}</small></h2>${open ? `<div class="cf-files">${all.filter(([, it]) => it.env === k).map(([id]) => fileTile(id)).join('')}</div>` : `<p class="cf-sealed">🔏 Sealed. The evidence drive will tell you when to open it.</p>`}</section>`;
    m.innerHTML = `<div class="cf-dossier"><p class="small">These are the documents from your printed dossier, so you can pin them to the board.</p>${env('A', 'open first', true)}${env('B', 'open when the drive says so', D.unlocked.includes('security'))}${env('C', 'open when the drive says so', D.unlocked.includes('phone'))}</div>`;
    m.querySelectorAll('[data-open]').forEach(b => b.onclick = () => openItem(b.dataset.open));
  }

  // ---------------- item viewer ----------------
  function modal(html) {
    const md = document.getElementById('modal');
    md.innerHTML = `<div class="cf-sheet"><button class="cf-x" aria-label="Close">×</button>${html}</div>`; md.hidden = false;
    md.querySelector('.cf-x').onclick = () => md.hidden = true;
    md.onclick = e => { if (e.target === md) md.hidden = true; };
  }
  const table = (cols, rows) => `<div class="cf-tw"><table class="cf-t"><thead><tr>${cols.map(c => `<th>${esc(c)}</th>`).join('')}</tr></thead><tbody>${rows.map(r => `<tr>${r.map(c => `<td>${esc(c)}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`;
  function bodyOf(it) {
    switch (it.type) {
      case 'photo': return `<figure class="cf-photo"><img src="${esc(it.img)}" alt=""><figcaption>${esc(it.caption)}</figcaption></figure>`;
      case 'cctv': return `<div class="cf-cctv"><div class="cf-zoom"><img src="${esc(it.img)}" alt=""></div><p class="small">Exported from the recorder. Tap the image to enhance; move to pan.</p></div>`;
      case 'video': return `<video class="cf-video" src="${esc(it.video)}" poster="${esc(it.poster)}" controls playsinline loop></video>`;
      case 'post': return `<div class="cf-post"><div class="cf-post-h">@${esc(it.account)} · <span>${esc(it.posted)}</span></div>${it.img ? `<img src="${esc(it.img)}" alt="">` : ''}<p>${esc(it.caption)}</p><p class="small">♥ ${esc(it.likes)}</p>${it.note ? `<p class="cf-note">${esc(it.note)}</p>` : ''}${it.exif ? `<details class="cf-exif"><summary>ⓘ File info</summary>${table(['Field', 'Value'], Object.entries(it.exif))}</details>` : ''}</div>`;
      case 'table': return `${it.note ? `<p class="small">${esc(it.note)}</p>` : ''}${table(it.cols, it.rows)}`;
      case 'ticket': return `<div class="cf-ticket">${it.lines.map(([t, w, x]) => `<div><b>${esc(t)} · ${esc(w)}</b><p>${esc(x)}</p></div>`).join('')}</div>`;
      case 'chat': return `<div class="cf-chat">${it.msgs.map(([t, w, x]) => `<div class="${w === (it.me || 'Victor') ? 'me' : ''}"><p>${esc(x)}</p><span>${esc(w)} · ${esc(t)}</span></div>`).join('')}</div>`;
      case 'email': return `<div class="cf-mail"><p class="small">From: ${esc(it.from)} · ${esc(it.time)}</p><h3>${esc(it.title)}</h3><p>${nl(it.body)}</p></div>`;
      case 'statement': return `<div class="cf-stmt"><p class="small">${esc(it.who)} · recorded ${esc(it.time)}</p><p>${nl(it.text)}</p></div>`;
      case 'letter': return `<div class="cf-letter"><p class="small">From: ${esc(it.from)}<br>To: ${esc(it.to)}<br>${esc(it.date)}</p>${it.body.map(p => `<p>${esc(p)}</p>`).join('')}</div>`;
      case 'memo': return `<div class="cf-letter"><p class="small">${esc(it.from)} · ${esc(it.date)}</p>${it.body.map(p => `<p>${esc(p)}</p>`).join('')}</div>`;
      case 'catalogue': return `<div class="cf-cat"><p class="small">${esc(it.sale)}</p>${it.lots.map(l => `<div class="${l.highlight ? 'hl' : ''}">${l.highlight && it.img ? `<img src="${esc(it.img)}" alt="">` : ''}<b>Lot ${l.no}</b> · ${esc(l.artist)}<br><i>${esc(l.title)}</i><br>Estimate ${esc(l.estimate)}${l.text ? `<p>${esc(l.text)}</p>` : ''}</div>`).join('')}</div>`;
      case 'cloakroom': return `<div class="cf-hand">${table(['Ticket', 'Hook', 'Item', 'In', 'Out', 'Note'], it.rows)}${it.notes.map(n => `<p>${esc(n)}</p>`).join('')}</div>`;
      case 'interrogation': {
        const evs = Object.entries(D.items).filter(([k, v]) => v.type !== 'interrogation').sort((x, y) => String(x[1].title || x[0]).localeCompare(String(y[1].title || y[0])));
        return `<div class="cf-int"><img class="cf-int-p" src="${esc(it.img)}" alt=""><p class="cf-int-i"><i>${esc(it.intro)}</i></p></div>
<h3>Ask</h3><div class="cf-int-q">${it.questions.map((q, i) => `<button type="button" class="btn btn-ghost btn-small" data-q="${i}">${esc(q.q)}</button>`).join('')}</div>
<h3>Confront with evidence</h3><p class="small">Put a piece of evidence on the table and watch the reaction. New questions and reactions appear when you open more of the case.</p>
<p><select id="cf-ev" class="cf-ev">${evs.map(([k, v]) => `<option value="${esc(k)}">${esc(v.title || k)}</option>`).join('')}</select> <button type="button" class="btn btn-small" id="cf-conf">Show it</button></p>
<div id="cf-tr" class="cf-tr"></div>`;
      }
      case 'plan': return `<figure class="cf-photo"><img src="${esc(it.img)}" alt=""><figcaption>${esc(it.caption || '')}</figcaption></figure>${it.notes ? `<ul class="cf-lines">${it.notes.map(l => `<li>${esc(l)}</li>`).join('')}</ul>` : ''}`;
      case 'floorplan': return `<div class="cf-plan">${[['Ground floor', it.ground], ['First floor', it.first], ['Basement', it.basement], ['Cameras', it.cameras]].map(([h, l]) => `<div><h3>${h}</h3><ul>${l.map(x => `<li>${esc(x)}</li>`).join('')}</ul></div>`).join('')}</div>`;
      case 'newspaper': return `<div class="cf-paper"><p class="cf-ph">${esc(it.paper)}</p><p class="small">${esc(it.date)} · ${esc(it.kicker)}</p><h3>${esc(it.headline)}</h3><p><i>${esc(it.sub)}</i></p>${it.body.map(p => `<p>${esc(p)}</p>`).join('')}</div>`;
      case 'contract': return `<div class="cf-contract"><h3>${esc(it.title)}</h3><p class="small">${esc(it.no)} · ${esc(it.date)}</p>${it.parties.map(p => `<p>${esc(p)}</p>`).join('')}${it.clauses.map(([h, t]) => `<p><b>${esc(h)}</b><br>${esc(t)}</p>`).join('')}<p class="cf-sigs">${it.sign.map(n => `<span>${esc(n)}</span>`).join('')}</p></div>`;
      case 'tabloid': return `<div class="cf-tab"><p class="cf-tabh">${esc(it.site)} · ${esc(it.section)}</p><p class="small">${esc(it.date)}</p><h3>${esc(it.headline)}</h3>${it.body.map(p => `<p>${esc(p)}</p>`).join('')}</div>`;
      case 'guestlist': { const sig = (n, k) => { const w = n.split(',')[0]; return k ? `<span class="cf-sig${k === 'sig2' ? ' alt' : ''}" style="transform:rotate(${(w.length % 5) - 2}deg)">${esc(k === 'sig2' ? n.split(',')[1]?.trim()[0] + '. ' + w : w)}</span>` : ''; };
        return `<div class="cf-guest"><p class="cf-gh">${esc(it.venue)}</p><p><b>${esc(it.event)}</b> · ${esc(it.date)} · host ${esc(it.host)}</p><div class="cf-tw"><table class="cf-t"><thead><tr>${it.cols.map(c => `<th>${esc(c)}</th>`).join('')}</tr></thead><tbody>${it.rows.map(r => `<tr><td>${esc(r[0])}</td><td>${esc(r[1])}</td><td>${esc(r[2])}</td><td>${esc(r[3])}</td><td>${sig(r[1], r[4])}</td></tr>`).join('')}</tbody></table></div><p class="cf-hand2">${esc(it.foot)}</p></div>`; }
      case 'invoice': return `<div class="cf-inv"><div class="cf-invh"><div><b>${esc(it.from)}</b><br><span class="small">${esc(it.addr)}</span></div><h3>${esc(it.head || 'INVOICE')}</h3></div><p class="small">${esc(it.no)} · ${esc(it.date)}<br>To: ${esc(it.to)}</p>${table(it.cols || ['Description', 'Qty', 'Price DKK', 'Amount DKK'], it.lines)}<p class="cf-invt">Subtotal ${esc(it.subtotal)}<br>${esc(it.vat)}<br><b>TOTAL ${esc(it.total)}</b></p><p class="small">${esc(it.pay)}</p>${it.note ? `<p class="cf-hand2">${esc(it.note)}</p>` : ''}${it.found ? `<p class="cf-note">${esc(it.found)}</p>` : ''}</div>`;
      case 'browser': return `<p class="small">${esc(it.note || '')}</p>${it.sections.map(x => `<div class="cf-brw"><div class="cf-brw-h">${esc(x.device)} · ${esc(x.owner)}</div>${x.rows.map(([t, k, q]) => `<p><span>${esc(t)}</span><b class="${k === 'visit' ? 'v' : ''}">${k === 'visit' ? '↗' : '⌕'}</b> ${esc(q)}</p>`).join('')}</div>`).join('')}`;
      case 'report': return `<div class="cf-rep"><p class="cf-rep-o">${esc(it.org)}</p><h3>${esc(it.head)}</h3><p class="small">${esc(it.date)}</p>${it.pages.map(p => p.missing ? `<div class="cf-rep-p miss"><b>Page ${p.no} of 5 – ${esc(p.h)}</b><p>This page is not in the file. The page numbers jump from ${p.no - 1} to ${p.no + 1}.</p></div>` : `<div class="cf-rep-p"><b>${p.no}. ${esc(p.h)}</b>${p.body.map(x => `<p>${esc(x)}</p>`).join('')}<span class="cf-rep-n">page ${p.no} of 5</span></div>`).join('')}</div><p class="cf-note">${esc(it.found)}</p>`;
      case 'sigs': return `<p class="small">${esc(it.by)}</p><p>${esc(it.intro)}</p><div class="cf-sigs-t">${it.rows.map(([l, src, txt, k]) => `<div><span class="small">${esc(l)} · ${esc(src)}</span><i class="cf-spec ${esc(k)}">${esc(txt)}</i></div>`).join('')}</div><ul class="cf-lines">${it.findings.map(f => `<li>${esc(f)}</li>`).join('')}</ul>`;
      case 'list': return `<p class="small">${esc(it.by)}</p><ul class="cf-lines">${it.lines.map(l => `<li>${esc(l)}</li>`).join('')}</ul>`;
      case 'notebook': return `<div class="cf-note-p">${it.lines.map(l => `<p>${esc(l)}</p>`).join('')}</div>`;
      case 'receipt': return `<div class="cf-rcpt"><b>${esc(it.title)}</b><p>Opened ${esc(it.opened)}</p>${it.items.map(([t, x, p]) => `<p><span>${esc(t)}</span> ${esc(x)} <span>${esc(p)}</span></p>`).join('')}<p>Closed ${esc(it.closed)} · Total ${esc(it.total)}</p></div>`;
      case 'dossier': { const p = it.p; const row = (k, v) => v ? `<tr><th>${k}</th><td>${esc(v)}</td></tr>` : '';
        return `<div class="cf-dos"><img src="${esc(it.img)}" alt=""><table>${row('Name', p.name)}${row('Age', p.age)}${row('Born', p.dob)}${row('Occupation', p.occupation)}${row('Height', p.height)}${row('Weight', p.weight)}${row('Eyes', p.eyes)}${row('Hair', p.hair)}${row('Hands', p.hands)}${row('Security card', p.card)}</table></div>
          ${p.features ? `<h4>Distinguishing features</h4><ul>${p.features.map(x => `<li>${esc(x)}</li>`).join('')}</ul>` : ''}
          ${p.public ? `<h4>Public persona</h4><ul>${p.public.map(x => `<li>${esc(x)}</li>`).join('')}</ul>` : ''}
          ${p.private ? `<h4>Private personality</h4><ul>${p.private.map(x => `<li>${esc(x)}</li>`).join('')}</ul>` : ''}
          ${p.notes ? `<ul>${p.notes.map(x => `<li>${esc(x)}</li>`).join('')}</ul>` : ''}${p.relation ? `<p><b>Relation to the victim:</b> ${esc(p.relation)}</p>` : ''}`; }
    }
    return '';
  }
  function openItem(id) {
    const it = D.items[id]; if (!it) return;
    const pinned = B.cards.some(c => c.ref === id);
    modal(`<p class="eyebrow">${it.env === 'drive' ? 'Evidence drive' : 'Envelope ' + esc(it.env)}</p><h2>${esc(it.title)}</h2>${bodyOf(it)}<p class="cf-actions"><button class="btn btn-small" id="pin" ${pinned ? 'disabled' : ''}>${pinned ? '📌 On the board' : '📌 Pin to board'}</button></p>`);
    const z = document.querySelector('.cf-zoom');
    if (z) { const img = z.querySelector('img'); z.onclick = () => z.classList.toggle('on'); z.onmousemove = e => { if (!z.classList.contains('on')) return; const r = z.getBoundingClientRect(); img.style.transformOrigin = `${(e.clientX - r.left) / r.width * 100}% ${(e.clientY - r.top) / r.height * 100}%`; }; }
    document.getElementById('pin').onclick = () => { pin(id); document.getElementById('pin').disabled = true; document.getElementById('pin').textContent = '📌 On the board'; };
    if (it.type === 'interrogation') {
      const tr = document.getElementById('cf-tr'), who = esc(D.suspects.find(x => x.id === it.who)?.name || '');
      const add = (q, a) => { tr.insertAdjacentHTML('afterbegin', `<div class="cf-tr-e"><p class="cf-tr-q">${q}</p><p class="cf-tr-a"><b>${who}:</b> ${esc(a)}</p></div>`); };
      document.querySelectorAll('.cf-int-q [data-q]').forEach(b => b.onclick = () => { const q = it.questions[+b.dataset.q]; add('You: ' + esc(q.q), q.a); });
      document.getElementById('cf-conf').onclick = () => { const ev = document.getElementById('cf-ev').value; const c = it.confront.find(x => x.ev === ev);
        add('You put <b>' + esc(D.items[ev]?.title || ev) + '</b> on the table.', c ? c.a : it.default); };
    }
  }
  function pin(id) {
    if (B.cards.some(c => c.ref === id)) return;
    const n = B.cards.length; B.cards.push({ id: 'c' + Date.now().toString(36), ref: id, x: 40 + (n * 190) % 1900, y: 680 + Math.floor(n / 10) * 70 });
    saveBoard();
  }

  // ---------------- red-string board ----------------
  function board() {
    const m = document.getElementById('cfm');
    m.innerHTML = `<div class="cf-btools"><button class="btn btn-small" id="addn">🗒 Add note</button> <span class="small" id="bhelp">Drag cards to move them (on a phone: drag the red pin). 🧵 on a card ties red string to another card. Tap a string to label or cut it.</span> <button class="cf-link" id="reset">Reset board</button></div>
      <div class="cf-boardwrap"><div class="cf-board" id="bd"><svg id="bs" class="cf-strings"></svg></div></div>`;
    const bd = m.querySelector('#bd');
    B.cards.forEach(c => bd.appendChild(cardEl(c)));
    drawStrings();
    m.querySelector('#addn').onclick = () => { const wrap = m.querySelector('.cf-boardwrap'); B.cards.push({ id: 'n' + Date.now().toString(36), ref: 'note', text: 'Note…', x: wrap.scrollLeft + 60, y: wrap.scrollTop + 60 }); saveBoard(); board(); };
    m.querySelector('#reset').onclick = e => { if (e.target.dataset.sure) { B = defaultBoard(); saveBoard(); board(); } else { e.target.dataset.sure = 1; e.target.textContent = 'Click again to clear everything'; } };
  }
  function cardEl(c) {
    const el = document.createElement('div'); el.className = 'cf-card2' + (c.out ? ' out' : '') + (c.ref === 'note' ? ' note' : '') + (linkFrom === c.id ? ' linking' : ''); el.style.left = c.x + 'px'; el.style.top = c.y + 'px'; el.dataset.id = c.id;
    const it = D.items[c.ref];
    const isSus = c.ref.startsWith('suspect-');
    if (c.ref === 'note') el.innerHTML = `<div class="cf-pin"></div><textarea maxlength="300">${esc(c.text)}</textarea><div class="cf-cbtn"><button data-a="link" title="Red string">🧵</button><button data-a="del" title="Remove">✕</button></div>`;
    else if (!it) el.innerHTML = `<div class="cf-pin"></div><p class="small">Locked evidence</p><div class="cf-cbtn"><button data-a="del">✕</button></div>`;
    else el.innerHTML = `<div class="cf-pin"></div>${thumbOf(it) ? `<img src="${esc(thumbOf(it))}" alt="" draggable="false">` : `<span class="cf-ico">${iconOf(it)}</span>`}<b>${esc(it.title)}</b>${c.out ? '<span class="cf-stamp">RULED OUT</span>' : ''}<div class="cf-cbtn"><button data-a="open" title="Open">👁</button><button data-a="link" title="Red string">🧵</button>${isSus ? `<button data-a="out" title="Rule out / back in">${c.out ? '↩' : '🚫'}</button>` : ''}<button data-a="del" title="Remove">✕</button></div>`;
    el.querySelectorAll('[data-a]').forEach(b => b.onclick = e => { e.stopPropagation(); act(c, b.dataset.a); });
    const ta = el.querySelector('textarea'); if (ta) ta.oninput = () => { c.text = ta.value; saveBoard(); };
    el.addEventListener('pointerdown', e => {
      if (e.target.closest('button,textarea')) return;
      if (linkFrom && linkFrom !== c.id) { e.preventDefault(); addLink(linkFrom, c.id); return; }
      // On touch screens, only the red pin (✥ handle) drags, so the board can still be scrolled with a finger.
      if (e.pointerType !== 'mouse' && !e.target.closest('.cf-pin')) return;
      e.preventDefault(); dragging = true; el.setPointerCapture(e.pointerId); const sx = e.clientX, sy = e.clientY, ox = c.x, oy = c.y; el.classList.add('drag');
      const mv = ev => { c.x = Math.max(0, ox + ev.clientX - sx); c.y = Math.max(0, oy + ev.clientY - sy); el.style.left = c.x + 'px'; el.style.top = c.y + 'px'; drawStrings(); };
      const up = () => { dragging = false; el.classList.remove('drag'); el.removeEventListener('pointermove', mv); el.removeEventListener('pointerup', up); saveBoard(); };
      el.addEventListener('pointermove', mv); el.addEventListener('pointerup', up);
    });
    return el;
  }
  function act(c, a) {
    if (a === 'open') return openItem(c.ref);
    if (a === 'out') { c.out = !c.out; saveBoard(); return board(); }
    if (a === 'del') { B.cards = B.cards.filter(x => x !== c); B.links = B.links.filter(l => l.a !== c.id && l.b !== c.id); saveBoard(); return board(); }
    if (a === 'link') return pickLink(c);
  }
  // 🧵 opens a list of the other cards on the board – works on phones, where the target card is often off-screen.
  function pickLink(c) {
    const name = x => x.ref === 'note' ? '🗒 ' + (x.text || 'Note').slice(0, 40) : (D.items[x.ref]?.title || 'Locked evidence');
    const others = B.cards.filter(x => x.id !== c.id);
    if (!others.length) return modal('<h2>Red string</h2><p>Pin at least one more card to the board first.</p>');
    const tied = id => B.links.some(l => (l.a === c.id && l.b === id) || (l.b === c.id && l.a === id));
    modal(`<h2>🧵 Tie red string</h2><p>From <b>${esc(name(c))}</b> to …</p><div class="cf-pick">${others.map(x => { const it = D.items[x.ref]; const th = it && thumbOf(it);
      return `<button type="button" data-id="${esc(x.id)}" ${tied(x.id) ? 'disabled' : ''}>${th ? `<img src="${esc(th)}" alt="">` : `<span>${x.ref === 'note' ? '🗒' : it ? iconOf(it) : '🔒'}</span>`}<em>${esc(name(x))}</em>${tied(x.id) ? '<small>already tied</small>' : ''}</button>`; }).join('')}</div>`);
    document.querySelectorAll('.cf-pick button').forEach(b => b.onclick = () => { document.getElementById('modal').hidden = true; addLink(c.id, b.dataset.id); });
  }
  function addLink(a, b) {
    linkFrom = null;
    if (!B.links.some(l => (l.a === a && l.b === b) || (l.a === b && l.b === a))) B.links.push({ a, b, label: '' });
    saveBoard(); board();
  }
  function drawStrings() {
    const svg = document.getElementById('bs'); if (!svg) return;
    const pos = id => { const c = B.cards.find(x => x.id === id); const el = document.querySelector(`.cf-card2[data-id="${id}"]`); return c ? [c.x + (el ? el.offsetWidth / 2 : 80), c.y + 10] : null; };
    svg.innerHTML = B.links.map((l, i) => { const p = pos(l.a), q = pos(l.b); if (!p || !q) return '';
      const mx = (p[0] + q[0]) / 2, my = Math.max(p[1], q[1]) + 40 + Math.abs(p[0] - q[0]) * 0.06;
      return `<path d="M${p[0]},${p[1]} Q${mx},${my} ${q[0]},${q[1]}" class="cf-str" data-i="${i}"/>${l.label ? `<text x="${mx}" y="${(p[1] + q[1]) / 2 + 26}" class="cf-strl" text-anchor="middle">${esc(l.label)}</text>` : ''}`; }).join('');
    svg.querySelectorAll('.cf-str').forEach(pth => pth.onclick = () => {
      const l = B.links[+pth.dataset.i];
      modal(`<h2>Red string</h2><p>${esc(D.items[(B.cards.find(c => c.id === l.a) || {}).ref]?.title || 'Note')} ↔ ${esc(D.items[(B.cards.find(c => c.id === l.b) || {}).ref]?.title || 'Note')}</p><p><input id="sl" maxlength="60" value="${esc(l.label)}" placeholder="e.g. alibi doesn't fit"> <button class="btn btn-small" id="ss">Save</button> <button class="btn btn-ghost btn-small" id="sx">✂ Cut string</button></p>`);
      document.getElementById('ss').onclick = () => { l.label = document.getElementById('sl').value; saveBoard(); document.getElementById('modal').hidden = true; drawStrings(); };
      document.getElementById('sx').onclick = () => { B.links.splice(+pth.dataset.i, 1); saveBoard(); document.getElementById('modal').hidden = true; drawStrings(); };
    });
  }

  // ---------------- hints ----------------
  const L = D.labels || {};
  const stageNames = { security: L.security || 'Getting into the security system', phone: L.phone || "Unlocking Victor's phone", who: 'Who did it?', how: L.how || 'How did they get into the vault?', proof: 'Which evidence proves it?' };
  async function hints() {
    const m = document.getElementById('cfm');
    m.innerHTML = `<div class="cf-hints"><p>Each hint costs 8 points of your final score. Hints come in three steps – the last one gives the answer.</p><div id="hl">Loading…</div></div>`;
    const j = await api('hints'); const H = j.hints || {};
    m.querySelector('#hl').innerHTML = D.hintStages.map(s => `<section class="cf-hs"><h3>${esc(stageNames[s] || s)}</h3>${(H[s] || []).map((h, i) => `<p class="cf-hint"><b>Hint ${i + 1}</b> ${esc(h)}</p>`).join('')}${(H[s] || []).length < 3 ? `<button class="btn btn-ghost btn-small" data-h="${s}">Reveal hint ${(H[s] || []).length + 1} of 3</button>` : ''}</section>`).join('');
    m.querySelectorAll('[data-h]').forEach(b => b.onclick = async () => { const j = await api('hint', { stage: b.dataset.h }); if (j.used) D.hintsUsed = j.used; if (j.rev) D.rev = j.rev; render(); });
  }

  // ---------------- accusation ----------------
  function accuse() {
    const m = document.getElementById('cfm'), A = D.accuse;
    if (D.solution) {
      m.innerHTML = `<div class="cf-sol"><p class="cf-seal-k">${D.solved ? 'CASE CLOSED' : 'THE SEALED ENVELOPE – OPENED'}</p><h2>${D.solved ? '✅ Solved – score ' + D.score + ' / 100' : 'The Truth'}</h2>${D.solution.map(p => `<p>${esc(p)}</p>`).join('')}<p><a class="btn" href="/case-files">More case files</a></p></div>`;
      return;
    }
    m.innerHTML = `<form class="cf-acc" id="af"><h2>Make your accusation</h2><p class="small">All three parts must be right. A wrong accusation costs 10 points.</p>
      <h3>1 · ${esc(L.who || 'Who killed Victor Hale?')}</h3><div class="cf-who">${A.culprits.map(id => `<label><input type="radio" name="culprit" value="${id}" required><img src="${esc((D.suspects.find(s => s.id === id) || {}).img)}" alt=""><span>${esc(susName(id))}</span></label>`).join('')}</div>
      <h3>2 · ${esc(L.method || 'How did the killer get into the vault?')}</h3><div class="cf-opts">${A.methods.map(o => `<label><input type="radio" name="method" value="${o.id}" required> ${esc(o.text)}</label>`).join('')}</div>
      <h3>3 · Choose the ${A.pick} pieces of evidence that prove it</h3><div class="cf-opts" id="ev">${A.evidence.map(o => `<label><input type="checkbox" name="ev" value="${o.id}"> ${esc(o.text)}</label>`).join('')}</div>
      <p><button class="btn btn-big">Submit the accusation</button> <span id="cnt" class="small"></span></p><p id="am" class="cf-err"></p>
      </form><div class="cf-seal"><p class="cf-seal-k">SEALED ENVELOPE</p><h3>The Truth</h3><p>Open it only when your team is sure – or has given up. Once it is open, the case is closed for your team.</p><button type="button" class="btn btn-ghost" id="gu">Break the seal</button></div>`;
    const f = m.querySelector('#af'), cnt = m.querySelector('#cnt');
    const upd = () => { const n = f.querySelectorAll('[name=ev]:checked').length; cnt.textContent = n + ' of ' + A.pick + ' chosen'; };
    f.querySelectorAll('[name=ev]').forEach(x => x.onchange = upd); upd();
    f.onsubmit = async e => { e.preventDefault(); const ev = [...f.querySelectorAll('[name=ev]:checked')].map(x => x.value);
      const j = await api('accuse', { culprit: f.culprit.value, method: f.method.value, evidence: ev.join(',') });
      if (j.ok) { render(); } else { m.querySelector('#am').textContent = j.msg || j.error; if (j.attempts != null) D.attempts = j.attempts; if (j.rev) D.rev = j.rev; document.querySelector('.cf-stat').textContent = 'Wrong accusations ' + D.attempts; } };
    m.querySelector('#gu').onclick = async e => { if (!e.target.dataset.sure) { e.target.dataset.sure = 1; e.target.textContent = 'Sure? Click again – there is no going back.'; return; } await api('giveup'); render(); };
  }

  // ---------------- team sync ----------------
  setInterval(async () => {
    if (dragging || document.hidden || !document.getElementById('modal').hidden || document.activeElement?.tagName === 'TEXTAREA' || document.activeElement?.tagName === 'INPUT') return;
    const before = D.rev, un = D.unlocked.join(',');
    const j = await api('poll', { rev: D.rev, un });
    if (j.same || !j.data) return;
    if (D.board && JSON.stringify(D.board) !== JSON.stringify(B)) B = D.board;
    if (D.rev !== before && (tab !== 'accuse' || D.solution)) render();
  }, 8000);

  render();
})();
