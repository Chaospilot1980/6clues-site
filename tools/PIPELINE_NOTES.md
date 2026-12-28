# 6clues + Scanditech – working notes (kept in the repo)

The old notes file /home/claude/6clues_pipeline.md was lost when the cloud environment was replaced on 14 Dec 2026.
This file is the replacement, rebuilt from session context. Keep it in git. Never put secrets here (deploy keys live only in the scheduled prompts).

## Hard rules (Dennis)
- Never email a 6clues or Scanditech partner/contact except from the correct domain (@6clues.com / @scanditech.es). Never use the Gmail connector for business mail.
- Every 6clues change in all languages (en/es/de/fr); `php tools/i18n.php check` enforces it. Escape rooms and game nights are English-only.
- Never type passwords, never read/expose SMTP password, never commit secrets.
- Outreach: relevant non-competitors only, never the same person twice, max 2 per week.
- Downloads need Dennis's OK. Never enter payment details.
- Stop heavy work near 90 % weekly usage (resets the night to Friday).
- Scanditech: no SEO on /xcover/; GBP category must not be "Elektriker"; never claim official KNX partner status (the KNX licence is Dennis's private one).
- Never use Dennis's own ChatGPT tabs/chats; never delete his ChatGPT drafts.
- No mass mails; teachers did not opt in → no teacher mails. Newsletter only after Dennis says yes (draft app/nl_draft.txt). Villa Nordlys approved by Dennis 21 Dec – live.

## Direction (Dennis 10–13 Dec)
- Long-term traffic growth: more of what works (escape rooms, game nights, seasonal pages, AI answers) – not only schools; adults matter.
- Difficulty must be real: level 1 kids, level 2 a step up, level 3 genuinely hard (mysteries, escape rooms, game nights).

## Technical
- Deploy 6clues: from a 6clues.com page `fetch('/cron/deploy?force=1')` (if "0 files", wait 20 s and redo). Cron also deploys at :07.
- IndexNow: navigate a tab to `https://api.indexnow.org/indexnow?url=<URL>&key=<key>` (POST fetch is CORS-blocked). 6clues key = the .txt file in the repo root.
- Local dev: `php -S 127.0.0.1:8098 index.php` from the repo root.
- Mystery data: tools/mysteries/roundN.py → `python3 tools/export.py` → app/mysteries.php. Translations app/i18n/{es,de,fr}/mysteries/<slug>.json (segment map + i18n_hash).
- Level 3: `min_clues()` = 4; export validator rejects upcoming L3 cases where the culprit is the most-named suspect.
- Game nights: app/gamenight/<slug>.php + .solution.php; hidden until assets/img/gn/<slug>/cover.jpg exists.
- Escape rooms: app/escape.php (ESCAPE_ROOMS) + assets/js/escape-<slug>.js; art 1600x900 in assets/img/escape/<slug>/; `photo` hotspot boxes must be calibrated to the art; keep hotspots clear of exit/walk buttons at the bottom-left (y > 750).
- Images: ChatGPT page-level runner (localStorage.__gnrun, window.__one / window.__chain, rows in localStorage.__gnrows); sizes P 1024², E 1024x768, C 1600x1200, X 1600x900. Downloads land in Dennis's Downloads folder → device_stage_files.
- Scanditech: source sites/scanditech/ (build.py, es_data.py → public/; `python3 build.py`). Deploy needs a browser (deploy.php on scanditech.es).
- Unattended scheduled runs often have no Chrome (extension not connected / approval unanswered) → do code work + push, log, tell Dennis.

## Log
- 13 Dec: The New Year's Eve Express (2-player NYE escape room, level 2) LIVE. "Your next case" on all result screens (escape_next, next_after, gn_next). Christmas escape landing: "which room for which age" list. NYE landing FAQ for two players.
- 13 Dec AI check "free christmas escape room for kids online": Bing → 6clues #1. Google → not top 10; AI Overview cites Escape The Crate + The Suburban Mom (short, specific: minutes, age, families). Google snippet of /christmas-escape-room stale. Re-check ~20 Dec.
- 13 Dec traffic: no real drop (Sat 12 Dec 80 sessions vs 55 week before; AI +79 %); Wed/Thu spikes were classes. Schools close ~18 Dec → families/adults.
- 13 Dec Scanditech: 26889d7 (3 EN home FAQs) pushed, NOT deployed yet. AI check "smart home Marbella" still TODO.
- 14 Dec 6clues (daily run, no Chrome): /free-escape-rooms-for-kids got a "which room first" pick list by age/interest + FAQ for two kids. Monday full AI check (all 5 queries) NOT done – no browser.
- 14 Dec Scanditech (daily run): no Chrome; shell cannot reach scanditech.es (proxy blocks it) → 26889d7 still NOT deployed. No new change (quality over volume; one undeployed change is waiting).
- 15 Dec 6clues (daily run, no Chrome again): /murder-mystery-games-for-adults got a 'For a dinner party: Game Night case files' section (level-3 game nights) + FAQ 'Can you just guess the killer?' (4-clue rule). AI checks still pending.
- 15 Dec Scanditech: no Chrome again → nothing deployed, no new change (26889d7 still waiting).
- 16 Dec 6clues (no Chrome): /detective-games-online got 'Which level should I start with?' (L1/L2/L3 incl. 4-clue rule), a level-2 grid and 2 FAQs (case length, playing with friends).
- 16 Dec Scanditech: no Chrome → nothing deployed, no new change.
- 17 Dec 6clues (no Chrome): /escape-room-at-home – answer-first lead with live room count (38), 45–60 min (fixed old '20–40' and hardcoded '35'), all 3 two-player rooms, FAQ on playing from different houses.
- 17 Dec Scanditech: no Chrome → nothing deployed, no new change.
- 18 Dec 6clues (no Chrome): /christmas-murder-mystery (christmas_page() in index.php) got 2 FAQs built from live data: Christmas Game Night case files with players/minutes, and New Year's Eve (The Last Countdown + NYE Express). FAQPage JSON-LD verified.
- 18 Dec Scanditech: no Chrome → nothing deployed, no new change.
- 19 Dec 6clues (no Chrome): /new-years-eve-murder-mystery – 'Plan the evening' timeline for The Last Countdown (21:30 start folder → B → C → accuse before 23:50) + FAQ 'What time should we start?'. Facts from the case file (2–6 p, 120–150 min, 8 start docs).
- 19 Dec Scanditech: no Chrome → nothing deployed, no new change.
- 20 Dec (Dennis online, asked to prepare New Year's Eve for right after Christmas): Growth 7 days 909 players (peaks 211/195 Wed–Thu, schools), GSC 288 clicks mostly brand. Built: escape room The Midnight Balloons (family L1, 3 rooms, live), round51 = 3 NYE mysteries (the-missing-midnight-bell L1, the-harbour-fireworks-key L2, death-at-the-hogmanay-ball L3) with es/de/fr (tools/tr_round51.py, tools/i18n_segs.php), public 26 Dec (schedule.json entries, no daily), all 33 images. NYE landing: 'For the whole family' section + kids FAQ. Scanditech 26889d7 deployed + IndexNow.
- Local dev: php -S 127.0.0.1:8098 /tmp/router.php (router serves static files, else index.php).
- 20 Dec Scanditech daily: 26889d7 was already deployed + IndexNow this morning (07:40). No new change; Chrome tab approvals went unanswered during the scheduled runs, so no GSC/AI check today.
- 20 Dec midday (Dennis approving): 6clues all live (39 escape rooms; NYE images 200), IndexNow midnight-balloons + NYE landing. Google 'free new year's eve escape room for kids': weak competition (Pinterest #1, Twinkl, Suburban Mom 2020, teachingideas 2020, itch 'The Midnight Lock' new) – Pinterest pins for NYE would help. Scanditech: 'smart home Marbella' Google pos 52 (110 impr/28d, 0 clicks), no AI Overview; competitors smarthomemarbella.es (exact domain), marbellasmarthomes.com, artecon.es/smart-home, marbelladomotica.es/smart-home. Built /smart-home-marbella/ + /es/casa-inteligente-marbella/ (54f8b7c), deployed, IndexNow, GSC indexing requested.
- 20 Dec afternoon: 4 NYE Pinterest pins (tools/make_pin.py; fonts converted from assets/fonts woff2 to /tmp/fonts) saved via pin/create/button: Midnight Balloons → Escape Rooms for Kids & Families; NYE Express → Christmas Murder Mystery & Escape Rooms; The Last Countdown → Detective Puzzles for Adults; NYE games page → Christmas Murder Mystery & Escape Rooms. ChatGPT cleanup (Dennis asked + confirmed): deleted 231 image-generation chats via the UI menu (title check in the delete dialog); kept his own chats and the newest 'Billedgenerering'. RULE: after every image batch, delete the generated chats again (Dennis wants ChatGPT kept clean).
- 21 Dec 05:00 (Dennis asked for daily SEO + traffic ideas): Chrome offline; built-in browser works for 6clues.com/IndexNow (allowed) but is NOT signed in to Google/admin. Shipped: comeback_block() on result screens (tomorrow's daily case teaser EN + 📅 daily calendar reminder /daily.ics?lang=, no email), same button on homepage, GA4 event calendar_reminder via [data-ev]; mysteries_raw() helper; printable landing: live counts, 1–2½ h, NYE section + 2 FAQs; landing sections now skip null. Deployed + IndexNow. Watch calendar_reminder events and D7 retention (was 2 %).
- Ideas queued for traffic: (1) January 'back to school' class pack so teachers return when schools reopen ~7 Jan; (2) Pinterest: 1–2 pins/day (Pinterest ranks #1 on Google for NYE escape room); (3) Google non-brand weak (avg pos ~27) → backlinks via max 2 relevant outreach mails/week.

## Open
- Scanditech: next AI check rotation 'KNX installer Marbella'; watch /smart-home-marbella/ ranking.
- Full Monday AI check (Google AIO, Gemini, Bing Copilot, ChatGPT) for: best free online murder mystery games, free escape rooms online, free detective games, christmas escape room for kids, online mystery games.
- Harden older public L3 cases with the name tell (~50), most-played first.
- New mystery photos: auction-house/photo-cam-2, fencing-club/photo-cam-2.
- Laptop restart fix: Dennis runs Stop-automatisk-genstart.reg from Downloads.
- Escape-room task trig_01DQzAGfZxo6KezYd28o2KmE set for 23 Dec – do not create another.
- 21 Dec (Dennis: "do as much as possible now", all seasons, all languages): retention block + /daily.ics calendar reminder (GA event calendar_reminder); printable landing NYE section; app/landing_i18n.php = translated landings es/de/fr for NYE, Christmas, Valentine's, Halloween, summer + evergreen (detective-games-online, murder-mystery-for-kids, murder-mystery-games-for-adults) – all IndexNow'd; EN landings valentines-murder-mystery, halloween-murder-mystery, summer-mystery-games (seasons() now has paths + 'summer' 06-15..08-31); /new-year-classroom-activities; challenge share card /c/<code>/card.jpg (GD, app/fonts). Escape room 'a-table-for-two' (Valentine's, 2 players, solvable – tested solo) is DRAFT until 4 room images (shop, workshop, cafe, roof; 1600x900) are made and photo boxes calibrated, then remove 'draft'.
- 21 Dec afternoon: 'A Table for Two' LIVE (4 room images, calibrated); pins page-valentines-murder-mystery (saved to Detective Puzzles for Adults) + esc-a-table-for-two (made, not pinned yet). round53 = 3 Easter cases (the-stolen-simnel-cake L1, the-easter-market-cash-box L2, death-at-the-chocolate-works L3) with es/de/fr (tools/tr_round53.py + tools/tr53_data.py), public 2027-02-20, no daily. Easter landing /easter-murder-mystery EN+es/de/fr live (fills when round53 goes public). Live share card verified (/c/DFMU84/card.jpg, test play on the-easter-egg-hunt). ChatGPT image loop for round53: localStorage __r53 / __r53i / __r53urls in the chatgpt tab (SPA 'Ny chat' button, no reload) – delete those chats after install.
- 21 Dec evening: round53 all 30 images installed (7d6feb2, deployed); the 30 ChatGPT image chats deleted. esc-a-table-for-two pinned (Detective Puzzles for Adults).
- Open: Easter pin in Feb (covers exist now: make_pin with the-stolen-simnel-cake or death-at-the-chocolate-works cover); after 20 Feb IndexNow the 3 Easter cases + /easter-murder-mystery (all langs); Valentine's es/de/fr page fills when round52 goes public in Feb.
- 21 Dec 10:13 daily run (Chrome + built-in browser offline at run time): most of today already shipped in the live session (seasonal landings, Easter round, Villa Nordlys live, Christmas newsletter draft in app/nl_next.txt – NOT sent, awaiting Dennis + admin/outreach access). (a) /true-crime-mystery-games: answer-first 'In short' line with live count + 2 FAQs (how it works, how long) → 6 FAQPage questions. (b) AI-answer checks + weekly full 5-query check NOT done (no browser) – carry over to 22 Dec. Next answer-first candidates: /printable-murder-mystery-games (partly done 21 Dec), /.
- 21 Dec 10:43 Scanditech daily run (Chrome offline): one change only – climate/HVAC service FAQ: EN +1 (holiday mode), ES +2 (remote control, holiday mode) → EN 3 / ES 3 FAQPage questions. Pushed, NOT deployed (needs a scanditech.es page in Chrome) – deploy + IndexNow both URLs next run. AI check "smart home Marbella" still due.
- 21 Dec evening – MAIL FIX: mails (sign-in links, newsletter tests) went to spam / were rejected. SPF, DKIM (s=simplycom2) and DMARC all pass; cause was the Message-ID format (24 hex chars) → SpamAssassin MSGID_RANDY −2.6. Fixed in app/smtp.php (d5d3a58): <YmdHis.rand8.six-clues@6clues.com>. mail-tester.com: 7.6 → 10/10 for the HTML newsletter. Newsletter now sends multipart text+HTML (app/nl_next.txt markup: [img], [Label](url) buttons, CAPS headings, [box]). Debug tools (admin only): /admin/maildiag?send=1&to=<addr>, /admin/maildiag?nl=a&to=<addr>, /admin/bounces[?all=1] (IMAP; the SMTP mailbox inbox is empty – bounces don't land there). Admin works in Dennis's Chrome (signed in); built-in browser is NOT signed in.
- 21 Dec 12:19 UTC: Christmas newsletter SENT to 273 subscribers (Dennis said 'Send'). Draft archived as app/nl_sent_2026-12-21_christmas.txt (put the next one in app/nl_next.txt to prefill /admin/newsletter).
- 22 Dec 10:13 daily run (Chrome offline): (a) /how-to-host-a-murder-mystery-party answer-first 'In short' (6 steps + live case-file count, 2–8 players, 1½–2½ h) + 2 FAQs (cost, Christmas/NYE) → 6 FAQPage Qs. NEWSLETTER: Dennis did not receive the 21 Dec Christmas newsletter (only the [TEST]); his Gmail has no copy and only 1 bounce (Outlook user unknown) + 2 old (19 Dec) bounces – bounces go to his Gmail (hello@ forwards). Likely bulk throttling (274 in ~4 min, 193 Gmail, new domain). Built a queue (3653557): 25 at once then ~40/h via the hourly cron, 2 s apart, 3 tries, reply stored per mail in nl_queue.info; utm_source=newsletter on 6clues links. NOT resent – next with Chrome: send one real copy to Dennis (maildiag?nl=a), check Gmail, then ask Dennis before re-queuing the Christmas mail (subscribers who did get it would get it twice). AI-answer query checks still overdue (no browser).
- 22 Dec 10:43 Scanditech daily run (Chrome offline): security/access FAQ EN +2, ES +2 (gate for staff from abroad, leak while empty) → 3/3. Pushed, NOT deployed – together with 21 Dec climate FAQ (b065346). Next run with browser: deploy + IndexNow /services/climate-hvac-control/, /es/servicios/climatizacion/, /services/security-access/, /es/servicios/seguridad-videoportero/; AI check 'smart home Marbella' still due.
- 23 Dec 10:13 daily run (Chrome offline again): (a) /murder-mystery-dinner-party answer-first 'In short' (live case-file count, 2–8 players, 1½–2½ h) + 2 FAQs (how long, NYE dinner) → 6 FAQPage Qs. (b) no browser – WebSearch only (not AI Overviews) for "free online murder mystery games": results led by indiedb Midnight Casebook (competitor, browser whodunits + Christmas case), lovetoknow, Yahoo/The Spruce "13 free murder mystery games", crazygames detective, teambuilding.com virtual murder mystery (15 picks), museumhack "19 online murder mystery games" – the last three are roundup outreach candidates (not yet contacted; outreach needs Chrome admin). Newsletter re-send test still pending (needs Chrome).
- 23 Dec 10:43 Scanditech daily run: Chrome offline – no code change (b065346 + 6b80919 still undeployed), no AI check.
- 23 Dec 11:20 escape-room run (Chrome offline): NEW 'the-snowbound-lodge' (level 1 family, winter not Christmas so it lasts to Feb, 2 players or solo; A = kitchen + boot room, B = bunk room + attic, food lift between kitchen/bunk room; puzzles: split locker code 352, star-boot key (needs B's drawing), lift passing, radio channel 14 from fridge magnet, fuse box ON-OFF-ON-ON from attic plan, final radio call). Full solo Playwright win run OK, no JS errors; fixed: food lift could be overwritten (now refuses when full). DRAFT until 4 room images (kitchen, bootroom, bunkroom, attic; 1600x900) are made + photo boxes calibrated (current boxes are placeholders). Partner stats for The Two Cabins not checked (needs Chrome admin). Next escape room run: Wed 6 Jan 11:20.
- 24 Dec 10:13 daily run (Chrome offline): /office-murder-mystery-party was already answer-first; made it season-proof for January (dropped 'New for December', added Case Files Lot 47 + Villa Nordlys for new-year kick-offs + FAQ 'January kick-off / team day') → 7 FAQPage Qs. No GSC/AI checks/newsletter test (no browser).
- 24 Dec 10:43 Scanditech daily run: Chrome offline – no code change (b065346 + 6b80919 still undeployed), no AI check.
- 25 Dec 10:13 daily run (Chrome offline): /whodunit-puzzles-for-adults answer-first 'In short' (live L3 count, 15–30 min, Case Files 2–4 h) + 3 FAQs (score, hardest case, play with friends) → 5 FAQPage Qs. No browser checks.
- 25 Dec 10:43 Scanditech daily run: Chrome offline – no code change (b065346 + 6b80919 still undeployed), no AI check.

## 25 Dec 2026 (afternoon, Dennis: "too easy, bold clues, missing images, newsletter never arrived")
- Difficulty: <b>/<strong> stripped from all Game Night clue files (327) and, at render time, from L2+ mystery evidence/posters (mystery_unbold, applied AFTER translation so i18n hashes stay valid).
- Escape engine v10: LEVEL from data-level; L2+ modal text unbolds plain <b>/<u>/<strong> only (widgets use <b id=..> – v9 broke them, fixed); L2+ hints cost 5/5/10 min.
- Rewrote NYE Express + A Table for Two clue text (no spelled-out codes / times). Both Playwright-won.
- 6 missing Game Night images generated + installed (tools/gamenight_images.md now 0 open).
- The Snowbound Lodge (L1, partner/solo) live: 4 painted rooms, hotspots calibrated, linked from /free-escape-rooms-for-kids, IndexNow sent.
- ChatGPT: 10 image chats deleted.
- New Year newsletter (nl2) queued 14:29 to 354 subscribers; Dennis's copy confirmed in Gmail INBOX 14:30. 25 + 40/run, all Simply replies "250 Ok". /admin/maildiag?q=1 shows queue results (ME rows first).
- Note: _domainkey has no DKIM record for 6clues.com – SPF+DMARC pass via Simply; consider enabling DKIM at Simply.
- Open: deeper Game Night difficulty (red herrings / fewer direct statements) not yet done.
- Evening: new premium Case File "The Night Crossing" (premium_of overboard-at-midnight) live. Builder tools/casefiles/build_the_night_crossing.py (has integrity checks), deck plan tools/casefiles/deckplan_the_night_crossing.py, 24 ChatGPT images (chats deleted), media via casefile_media.py, 50-page PDF (needs pip qrcode). Play-tested on live as admin via API (locks, wrong/right accusations), progress reset afterwards.
- Newsletter nl2 fully sent (354/354, 0 failed).

## 25 Dec evening – difficulty v2 (Dennis: "big games must be hard: red herrings, shopping lists, interviews… something you enjoy puzzling over")
- Villa Nordlys v2 LIVE (tools/casefiles/expand_villa_nordlys.py, idempotent): +10 docs, pick 5, two proof groups. PDF rebuilt (60 p).
- Night Crossing v2 LIVE since 18:55 (image made, PDF 63 p). Was: builder v2 done (+15 docs, Instagram photo clue 'insta-stag.jpg' = bar at 01:17 with corner booth/table 14 EMPTY and a phone on its table, stag party in foreground). Needs that image (ChatGPT, Chrome was offline) → rebuild JSON (python3 tools/casefiles/build_the_night_crossing.py), casefile_media, PDF, commit, deploy.
- Dennis's Philippine case kit photos are in his ChatGPT (he gave explicit OK to look at them) – study them for document variety/style when Chrome is online.
- Game nights hardening pattern (done: overboard-at-midnight, the-silent-stradivarius): remove 'note' lines that state conclusions; names → IDs needing a cross-reference; neutral gate questions/choices; vaguer hints; +3–4 red-herring docs (A07, B07, B08, C07); update solution evidence/conclusions/others.
- Done also: false-signal, the-last-countdown, the-empty-frame.
- TODO next (2 per run): the-blue-folder, the-secret-santa, the-christmas-market-cash-box, then the L3 files in the other format (the-last-broadcast, the-last-invitation, the-other-name, under-the-floorboards, zero-point).

- Dennis's 'Cold Case Zero' kit photos: NOT found in his ChatGPT (searched chats, library/Rum, history search). Only a mention in 'Promovering af gådespil'. Ask him where they are if needed.
- Two old image chats of ours remain in his ChatGPT ('Billedgenerering' – Hogmanay prompt, 'Noirfest ved den italienske søvilla.png'); auto mode blocked deleting them – needs Dennis's explicit OK.

## 26–27 Dec daily runs (run of 26 Dec was interrupted ~21 h by a worker restart; finished 27 Dec 08:30)
- 6clues: NYE cases public 26 Dec (the-missing-midnight-bell, the-harbour-fireworks-key, death-at-the-hogmanay-ball + winter death-at-the-ski-lodge) verified local + live in /mysteries and /new-years-eve-murder-mystery (es/de/fr); ski lodge is not on the NYE landing (winter case, fine). IndexNow 9 URLs.
- Game nights hardened: the-blue-folder, the-secret-santa. TODO next (2 per run): the-christmas-market-cash-box, the-last-broadcast, the-last-invitation, the-other-name, under-the-floorboards, zero-point (+ any other L2/L3).
- AI answers (a): /printable-murder-mystery-games answer-first + 2 FAQs (hardest printable = Case Files; no kit). Deployed fecb33e, IndexNow.
- AI answers (b): Google "free escape rooms online" (US) – AI Overview cites Enchambered (Sacramento Escape Room), Online Escape Room Games (Pirate Panic), Somewhere 2 eScape; 6clues absent. AIO lists player count, minutes, difficulty and 'free' per site → keep those facts explicit on /free-escape-rooms-online & /escape-room-at-home.
- Scanditech: b065346 + 6b80919 were already deployed 25 Dec (prompt status was stale). Google "smart home Marbella" (gl=es): no AI Overview; ads uncom.es, smarthomemarbella.es, Magnum; organic smarthomemarbella.es, artecon.es, marbellasmarthomes.com. GSC card: scanditech.es 113 impressions/28 d (+927 %), avg pos 53.6, 0 clicks. No code change this run.

## 27 Dec daily runs
- 6clues: game nights hardened: the-christmas-market-cash-box, the-last-broadcast (board member now only via register C-08/C-09; S-08 handbook replaces the hint note). escape-room-at-home: 'In short' + 'Every room at a glance' table (level/players/minutes/mode), site.css v33. Pushed 8a4f5f4 – Chrome went offline before deploy/IndexNow; hourly cron (:07) deploys it. IndexNow still owed for /escape-room-at-home, /game-night/the-christmas-market-cash-box, /game-night/the-last-broadcast, /game-night/the-blue-folder, /game-night/the-secret-santa (last two sent 26 Dec? – only blue-folder/secret-santa were sent with fecb33e; resend is harmless).
- Built-in browser (remote-devices Claude_Browser) tools are no longer in this session – no fallback when Chrome is offline. Chrome tab creation now sometimes waits for an approval that times out.
- Game night TODO next: the-last-invitation, the-other-name, under-the-floorboards, zero-point.
- Scanditech 27 Dec: no browser → no code change, no AI check (next: "KNX installer Marbella").

## 27 Dec midday push (Dennis: "much more traffic – don't wait for tomorrow")
- GSC 28 d non-brand demand: office murder mystery party/game 313 impr (pos 71–80), whodunit team building game 46 (pos 92), detective games online cluster ~180 (pos ~62), free christmas murder mystery game 22 (pos 20). 90 % of clicks are brand.
- NEW landing /team-building-murder-mystery (route regex in index.php line 32 + footer link) + office page: format table + step-by-step; detective-games-online 'In short' + investigation FAQ. Deployed 71d66e6/3400f9d, IndexNow.
- Outreach (this week's 2, from hello@6clues.com via /admin/outreach): paraash@hoorayteams.com (13 Free Murder Mystery Games for Teams), tasia@museumhack.com (19 Online Murder Mystery Games). Emails from published company patterns (no addresses on pages) – watch for bounces. Next week: snacknation, teambonding, confetti blog.
- GSC URL-inspection deep link now 404s – rely on sitemap + IndexNow.
- Scanditech "KNX installer Marbella" (gl=es): NO AI Overview; Scanditech in the local pack (3rd: Smart-IoT, Sostera, Scanditech) and organic #2 (home page) + /services KNX page further down page 1. Competitors: uncom.es (ads, 'certified'), marbelladomotica.es #1, bilotex.com, livius.one, smart-iot.es.
- Asked Dennis: create a Pinterest profile for 6clues (printables) on hello@6clues.com? (needs his OK).
- Pinterest: account ALREADY EXISTS (sixcluesgames, business, 5.4k monthly views, boards: Detective Puzzles for Adults, Christmas Murder Mystery & Escape Rooms, Escape Rooms for Kids & Families, Free Printable Murder Mystery Games). 27 Dec saved 5 new pins via pin/create/button (click the board button found with find 'board button <name>'): Night Crossing → Detective Puzzles; Villa Nordlys, team building, dinner party → Free Printable; Snowbound Lodge → Kids & Families. gn-the-secret-santa.jpg made but held for next Christmas. Plan: 1–2 pins per daily run (pin images in assets/img/pins via tools/make_pin.py; fonts in /tmp/fonts – convert from assets/fonts woff2 if /tmp wiped).
- 27 Dec afternoon: growth data (7 d): 890 players (~130/day), mystery completion 69 %, D7 retention 1 % (!), challenge rate 6 %, viral 2/800; escape finish rate ~30–45 %; L3 still too easy (45 % right after 1–2 clues, n=22). Share/emoji-row feature already exists (index.php ~line 513).
- NEW tools/portal_build.py <slug> [portal] → /home/claude/portal/<slug>-<portal>.zip: offline HTML5 package (saves stubbed, links → 6clues.com with utm, fixed '39 more free escape rooms' banner). Tested the-clockmakers-last-hour + the-last-night-train: no JS errors, no 404s. Next: itch.io account (hello@6clues.com – Dennis must type the password himself at sign-up) or send builds to GamePix (Xsolla contact k.nekrasov@xsolla.com, thread 25 Nov) – needs Dennis's go.

## 28 Dec daily run (Chrome offline – no GSC/IndexNow/AI check/Pinterest; pushed for the :07 cron deploy)
- Game nights hardened (v2.0): the-last-invitation (P11 log → card IDs + P20 card register; notes removed from P09/P12/P14/P15; P16 no longer names Nora's jacket; P17 → NVH Holding ApS, owner only in P23 register; red herrings P21 Emil debt letter, P22 Viktor's fake relay invoice, P24 Liv's unsent draft, spare card C-02 at 22:58, C-19 in conservatory 22:19–22:22) and the-other-name (Sundby ferry lockers 1–120 as decoy for key 218; 4-option neutral gates; invoice → client no. 0412; C-08 Gade client register incl. Jonas 0409 background check; B-08 Jonas messages; C-05 lab orders incl. J. Birk brochures + A. Krog flyers; C-05 cloud album members; C-09 Mikkel interview). gn_case: no missing/unused docs; solutions updated.
- Game night TODO next: under-the-floorboards, zero-point.
- AI answers (a): /murder-mystery-for-teens 'In short' (157 cases L2+, 22 kits) + 3 FAQs. Next: / (home).
- OWED when Chrome is back: IndexNow for /escape-room-at-home, /game-night/the-christmas-market-cash-box, /game-night/the-last-broadcast, /game-night/the-last-invitation, /game-night/the-other-name, /murder-mystery-for-teens; verify live; Monday weekly report numbers (GSC non-brand clicks, Pinterest, /admin/growth) vs 30-day targets.
- Portal: waiting for Dennis's OK to create itch.io account (hello@6clues.com; he types the password).

- Scanditech 28 Dec: Chrome offline → no code change, no AI check (next: "KNX installer Marbella" Bing Copilot / "home automation Marbella").
