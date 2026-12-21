<?php
/**
 * Translated seasonal landing pages (es/de/fr). Same path as the English page with a language prefix
 * (/es/new-years-eve-murder-mystery), written for local search terms, listing the translated mysteries of the season.
 * Escape rooms and Game Nights are English-only, so they are linked as such.
 * To add a season or language: add an entry here – routing, hreflang and the language menu pick it up automatically.
 */
function landing_i18n(): array {
    static $L = null;
    if ($L !== null) return $L;
    return $L = [
    'new-years-eve-murder-mystery' => [
        're' => '/new year|hogmanay|firework/i',
        'es' => [
            'title' => 'Juegos de misterio para Nochevieja gratis',
            'h1' => 'Misterios gratis para Nochevieja',
            'kicker' => 'Nochevieja · gratis',
            'description' => 'Juegos de misterio y detectives gratis para Nochevieja: casos cortos para resolver en familia o con amigos antes de las campanadas. Online o para imprimir, sin registro.',
            'lead' => '<b>Six Clues tiene casos de misterio gratis para Nochevieja</b>: seis pistas, un culpable y entre 5 y 30 minutos por caso. Se juegan en el móvil, la tableta o la tele, o se imprimen. Sin descargas y sin registro. Hay casos fáciles para niños (nivel 1) y casos difíciles para adultos (nivel 3).',
            'h_mys' => 'Misterios de Nochevieja en español',
            'i_mys' => 'Lee las declaraciones, compara las pruebas y descubre quién miente.',
            'h_en' => 'Más para Nochevieja (en inglés)',
            'i_en' => 'Nuestros escape rooms y la partida de misterio completa para adultos de momento solo están en inglés.',
            'h_lib' => 'Todos los misterios',
            'lib' => 'Ver todos los misterios gratis',
            'faq_h' => 'Preguntas frecuentes',
            'faq' => [
                ['¿Hay un juego de misterio gratis para Nochevieja?', 'Sí. En Six Clues hay misterios de Nochevieja gratis en español: cada caso tiene seis pistas y un culpable, y se resuelve en 5 a 30 minutos, online o impreso.'],
                ['¿Sirve para jugar en familia?', 'Sí. Los casos de nivel 1 son para niños a partir de unos 8 años, el nivel 2 es un paso más y el nivel 3 es realmente difícil, para adultos. Así toda la familia puede jugar a los mismos juegos.'],
                ['¿Cómo se juega en grupo?', 'Poned el caso en la tele y discutidlo juntos, o imprimid las seis pistas y repartidlas. Al final, cada uno dice quién cree que es el culpable.'],
                ['¿Hay que registrarse?', 'No. Puedes jugar sin cuenta. Solo si quieres guardar tus puntos y tu racha necesitas iniciar sesión.'],
            ],
        ],
        'de' => [
            'title' => 'Krimispiel für Silvester kostenlos – Krimirätsel',
            'h1' => 'Kostenlose Krimispiele für Silvester',
            'kicker' => 'Silvester · kostenlos',
            'description' => 'Kostenlose Krimispiele und Detektivrätsel für Silvester: kurze Fälle für Familie und Freunde bis Mitternacht. Online oder zum Ausdrucken, ohne Anmeldung.',
            'lead' => '<b>Six Clues hat kostenlose Krimifälle für Silvester</b>: sechs Hinweise, ein Täter und 5 bis 30 Minuten pro Fall. Spielbar auf Handy, Tablet oder Fernseher – oder einfach ausdrucken. Kein Download, keine Anmeldung. Leichte Fälle für Kinder (Stufe 1) und richtig schwere für Erwachsene (Stufe 3).',
            'h_mys' => 'Silvester-Krimis auf Deutsch',
            'i_mys' => 'Lies die Aussagen, vergleiche die Beweise und finde heraus, wer lügt.',
            'h_en' => 'Mehr für Silvester (auf Englisch)',
            'i_en' => 'Unsere Escape Rooms und das komplette Krimidinner-Spiel für Erwachsene gibt es bisher nur auf Englisch.',
            'h_lib' => 'Alle Krimifälle',
            'lib' => 'Alle kostenlosen Krimifälle ansehen',
            'faq_h' => 'Häufige Fragen',
            'faq' => [
                ['Gibt es ein kostenloses Krimispiel für Silvester?', 'Ja. Six Clues hat kostenlose Silvester-Krimis auf Deutsch: Jeder Fall hat sechs Hinweise und einen Täter und dauert 5 bis 30 Minuten – online oder ausgedruckt.'],
                ['Ist das auch etwas für Familien?', 'Ja. Fälle der Stufe 1 eignen sich für Kinder ab etwa 8 Jahren, Stufe 2 ist ein Schritt weiter, und Stufe 3 ist richtig schwer – für Erwachsene. So kann die ganze Familie dieselben Spiele spielen.'],
                ['Wie spielt man in der Gruppe?', 'Stellt den Fall auf den Fernseher und diskutiert gemeinsam, oder druckt die sechs Hinweise aus und verteilt sie. Am Ende sagt jeder, wen er für den Täter hält.'],
                ['Muss man sich anmelden?', 'Nein. Du kannst ohne Konto spielen. Nur wenn du Punkte und Serie speichern willst, meldest du dich an.'],
            ],
        ],
        'fr' => [
            'title' => 'Jeux d’enquête gratuits pour le Nouvel An',
            'h1' => 'Enquêtes gratuites pour le réveillon du Nouvel An',
            'kicker' => 'Nouvel An · gratuit',
            'description' => 'Jeux d’enquête et petites murder parties gratuites pour le réveillon : des affaires courtes à résoudre en famille ou entre amis avant minuit. En ligne ou à imprimer, sans inscription.',
            'lead' => '<b>Six Clues propose des enquêtes gratuites pour le réveillon du Nouvel An</b> : six indices, un coupable et 5 à 30 minutes par affaire. À jouer sur téléphone, tablette ou télé, ou à imprimer. Sans téléchargement ni inscription. Des affaires faciles pour les enfants (niveau 1) et vraiment difficiles pour les adultes (niveau 3).',
            'h_mys' => 'Enquêtes du Nouvel An en français',
            'i_mys' => 'Lisez les déclarations, comparez les preuves et trouvez qui ment.',
            'h_en' => 'Encore plus pour le réveillon (en anglais)',
            'i_en' => 'Nos escape games et la murder party complète pour adultes n’existent pour l’instant qu’en anglais.',
            'h_lib' => 'Toutes les enquêtes',
            'lib' => 'Voir toutes les enquêtes gratuites',
            'faq_h' => 'Questions fréquentes',
            'faq' => [
                ['Existe-t-il un jeu d’enquête gratuit pour le Nouvel An ?', 'Oui. Six Clues propose des enquêtes du Nouvel An gratuites en français : chaque affaire a six indices et un coupable, et se résout en 5 à 30 minutes, en ligne ou imprimée.'],
                ['Peut-on y jouer en famille ?', 'Oui. Le niveau 1 convient aux enfants dès 8 ans environ, le niveau 2 est un cran au-dessus et le niveau 3 est vraiment difficile, pour les adultes. Toute la famille peut jouer aux mêmes jeux.'],
                ['Comment jouer en groupe ?', 'Affichez l’affaire sur la télé et discutez ensemble, ou imprimez les six indices et distribuez-les. À la fin, chacun désigne le coupable.'],
                ['Faut-il s’inscrire ?', 'Non. Vous pouvez jouer sans compte. Il suffit de vous connecter si vous voulez garder vos points et votre série.'],
            ],
        ],
    ],
    'christmas-murder-mystery' => [
        're' => CHRISTMAS_RE,
        'es' => [
            'title' => 'Misterios de Navidad gratis – juegos de detectives navideños',
            'h1' => 'Misterios de Navidad gratis',
            'kicker' => 'Navidad · gratis',
            'description' => 'Juegos de misterio y detectives navideños gratis: casos cortos para resolver en familia, en clase o con amigos. Online o para imprimir, sin registro.',
            'lead' => '<b>Six Clues tiene misterios de Navidad gratis en español</b>: seis pistas, un culpable y entre 5 y 30 minutos por caso, desde el taller de Papá Noel hasta un robo en el mercadillo navideño. Online o impresos, sin registro. Nivel 1 para niños, nivel 3 de verdad difícil para adultos.',
            'h_mys' => 'Misterios navideños en español',
            'i_mys' => 'Los más nuevos primero.',
            'h_en' => 'Escape rooms de Navidad (en inglés)',
            'i_en' => 'Nuestros escape rooms navideños y las partidas de misterio completas de momento solo están en inglés.',
            'h_lib' => 'Todos los misterios',
            'lib' => 'Ver todos los misterios gratis',
            'faq_h' => 'Preguntas frecuentes',
            'faq' => [
                ['¿Hay misterios de Navidad gratis en español?', 'Sí. Six Clues tiene misterios navideños gratis en español: seis pistas, un culpable y entre 5 y 30 minutos por caso, online o para imprimir.'],
                ['¿Sirven para la clase?', 'Sí. Muchos profesores los usan antes de las vacaciones: proyectad el caso en la pizarra digital o imprimid las pistas para grupos. No hace falta que los alumnos se registren.'],
                ['¿Para qué edad son?', 'El nivel 1 es para niños a partir de unos 8 años, el nivel 2 es un paso más y el nivel 3 es difícil, para adolescentes y adultos.'],
                ['¿Hay que pagar algo?', 'No. Todos los casos son gratis, sin descargas y sin registro.'],
            ],
        ],
        'de' => [
            'title' => 'Weihnachtskrimi kostenlos – Krimirätsel für Weihnachten',
            'h1' => 'Kostenlose Weihnachtskrimis zum Mitraten',
            'kicker' => 'Weihnachten · kostenlos',
            'description' => 'Kostenlose Weihnachtskrimis und Detektivrätsel: kurze Fälle für Familie, Schulklasse oder Freunde. Online oder zum Ausdrucken, ohne Anmeldung.',
            'lead' => '<b>Six Clues hat kostenlose Weihnachtskrimis auf Deutsch</b>: sechs Hinweise, ein Täter und 5 bis 30 Minuten pro Fall – von der Weihnachtswerkstatt bis zum Diebstahl auf dem Weihnachtsmarkt. Online oder ausgedruckt, ohne Anmeldung. Stufe 1 für Kinder, Stufe 3 richtig schwer für Erwachsene.',
            'h_mys' => 'Weihnachtskrimis auf Deutsch',
            'i_mys' => 'Die neuesten zuerst.',
            'h_en' => 'Weihnachts-Escape-Rooms (auf Englisch)',
            'i_en' => 'Unsere Weihnachts-Escape-Rooms und die kompletten Krimidinner-Fälle gibt es bisher nur auf Englisch.',
            'h_lib' => 'Alle Krimifälle',
            'lib' => 'Alle kostenlosen Krimifälle ansehen',
            'faq_h' => 'Häufige Fragen',
            'faq' => [
                ['Gibt es kostenlose Weihnachtskrimis auf Deutsch?', 'Ja. Six Clues hat kostenlose Weihnachtskrimis auf Deutsch: sechs Hinweise, ein Täter und 5 bis 30 Minuten pro Fall – online oder zum Ausdrucken.'],
                ['Kann man die Krimis im Unterricht nutzen?', 'Ja. Viele Lehrkräfte nutzen sie vor den Ferien: den Fall auf das Smartboard bringen oder die Hinweise für Gruppen ausdrucken. Die Schüler brauchen kein Konto.'],
                ['Für welches Alter sind die Fälle?', 'Stufe 1 ist für Kinder ab etwa 8 Jahren, Stufe 2 ein Schritt weiter und Stufe 3 schwer – für Jugendliche und Erwachsene.'],
                ['Kostet das etwas?', 'Nein. Alle Fälle sind kostenlos, ohne Download und ohne Anmeldung.'],
            ],
        ],
        'fr' => [
            'title' => 'Enquêtes de Noël gratuites – jeux de détective',
            'h1' => 'Enquêtes de Noël gratuites',
            'kicker' => 'Noël · gratuit',
            'description' => 'Jeux d’enquête et de détective de Noël gratuits : des affaires courtes à résoudre en famille, en classe ou entre amis. En ligne ou à imprimer, sans inscription.',
            'lead' => '<b>Six Clues propose des enquêtes de Noël gratuites en français</b> : six indices, un coupable et 5 à 30 minutes par affaire – de l’atelier du père Noël au vol sur le marché de Noël. En ligne ou imprimées, sans inscription. Niveau 1 pour les enfants, niveau 3 vraiment difficile pour les adultes.',
            'h_mys' => 'Enquêtes de Noël en français',
            'i_mys' => 'Les plus récentes d’abord.',
            'h_en' => 'Escape games de Noël (en anglais)',
            'i_en' => 'Nos escape games de Noël et les murder parties complètes n’existent pour l’instant qu’en anglais.',
            'h_lib' => 'Toutes les enquêtes',
            'lib' => 'Voir toutes les enquêtes gratuites',
            'faq_h' => 'Questions fréquentes',
            'faq' => [
                ['Existe-t-il des enquêtes de Noël gratuites en français ?', 'Oui. Six Clues propose des enquêtes de Noël gratuites en français : six indices, un coupable et 5 à 30 minutes par affaire, en ligne ou à imprimer.'],
                ['Peut-on les utiliser en classe ?', 'Oui. Beaucoup d’enseignants les utilisent avant les vacances : affichez l’affaire au tableau numérique ou imprimez les indices pour des groupes. Les élèves n’ont pas besoin de compte.'],
                ['Pour quel âge ?', 'Le niveau 1 convient aux enfants dès 8 ans environ, le niveau 2 est un cran au-dessus et le niveau 3 est difficile, pour ados et adultes.'],
                ['Est-ce payant ?', 'Non. Toutes les affaires sont gratuites, sans téléchargement ni inscription.'],
            ],
        ],
    ],
    ];
}

function landing_i18n_ok(string $path, string $lang): bool {
    return (bool)preg_match('#^/([a-z0-9\-]+)$#', $path, $m) && isset(landing_i18n()[$m[1]][$lang]);
}

/** Renders the translated landing for the current language. Returns false if there is none (caller shows English). */
function landing_i18n_page(string $slug): bool {
    $all = landing_i18n()[$slug] ?? null; $T = $all[lang()] ?? null;
    if (!$T) return false;
    $re = $all['re'];
    $en = []; foreach (mysteries_en() as $m) $en[$m['slug']] = $m;
    $mys = array_values(array_filter(mysteries(), fn($m) => isset($en[$m['slug']]) && preg_match($re, $en[$m['slug']]['title'] . ' ' . $en[$m['slug']]['teaser'])));
    $mys = array_reverse($mys);
    $esc = array_filter(escape_rooms(), fn($r, $s) => empty($r['draft']) && preg_match($re, $r['title'] . ' ' . $r['teaser'] . ' ' . $s), ARRAY_FILTER_USE_BOTH);
    $gns = array_values(array_filter(array_map('gn_case', gn_slugs()), fn($c) => $c && preg_match($re, $c['title'] . ' ' . $c['teaser'])));
    page_start(['title' => $T['title'], 'path' => '/' . $slug, 'description' => $T['description']]);
    echo '<section class="gn-hero"><div class="wrap"><p class="kicker">' . e($T['kicker']) . '</p><h1>' . e($T['h1']) . '</h1><p class="lead">' . $T['lead'] . '</p></div></section>';
    if ($mys) echo '<section class="wrap"><h2>' . e($T['h_mys']) . '</h2><p>' . e($T['i_mys']) . '</p><div class="grid">' . implode('', array_map('mystery_card', array_slice($mys, 0, 12))) . '</div></section>';
    if ($esc || $gns) {
        echo '<section class="wrap"><h2>' . e($T['h_en']) . '</h2><p>' . e($T['i_en']) . '</p><ul class="agepick">';
        foreach ($esc as $s => $r) echo '<li><a href="/escape/' . e($s) . '" hreflang="en" data-nolang>' . e($r['title']) . '</a> – ' . e($r['tagline']) . '</li>';
        foreach ($gns as $c) echo '<li><a href="/game-night/' . e($c['slug']) . '" hreflang="en" data-nolang>' . e($c['title']) . '</a> – ' . e($c['tagline'] ?? $c['teaser']) . '</li>';
        echo '</ul></section>';
    }
    echo '<section class="wrap"><h2>' . e($T['h_lib']) . '</h2><p><a class="btn" href="/mysteries">' . e($T['lib']) . '</a></p></section>';
    echo faq_block($T['faq'], $T['faq_h']);
    page_end();
    return true;
}

/** Links to the translated seasonal pages that are in season now (for the home page in es/de/fr). */
function landing_i18n_season_links(): string {
    if (is_en()) return '';
    $map = ['new-years-eve-murder-mystery' => 'new-year', 'christmas-murder-mystery' => 'christmas'];
    $S = seasons(); $out = [];
    foreach ($map as $slug => $key) {
        $T = landing_i18n()[$slug][lang()] ?? null; if (!$T || !isset($S[$key])) continue;
        if (season_distance($S[$key][1], $S[$key][2]) <= 14) $out[] = '<a class="btn btn-ghost" href="/' . $slug . '">' . e($T['h1']) . '</a>';
    }
    return $out ? '<section class="wrap seasonal-links"><p>' . implode(' ', $out) . '</p></section>' : '';
}
