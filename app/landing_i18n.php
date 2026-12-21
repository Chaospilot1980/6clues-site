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
    'detective-games-online' => [
        'filter' => fn($m) => true,
        'esc' => fn($r, $s) => (int)($r['level'] ?? 1) >= 2,
        'es' => [
            'title' => 'Juegos de detectives online gratis – misterios para resolver',
            'h1' => 'Juegos de detectives y misterio online gratis',
            'kicker' => 'Juegos de detectives · gratis',
            'description' => 'Juegos de detectives online gratis en español: casos de misterio con seis pistas, un caso nuevo cada día y tres niveles de dificultad. Sin descargas y sin registro.',
            'lead' => '<b>Six Clues tiene más de 200 casos de misterio gratis en español</b>: lee seis pistas, descubre quién miente y señala al culpable. Un caso nuevo cada día, tres niveles (fácil, medio y realmente difícil) y entre 5 y 30 minutos por caso. Se juega en el navegador del móvil, la tableta o el ordenador, sin descargas ni registro.',
            'h_mys' => 'Los casos más nuevos',
            'i_mys' => 'Empieza por el nivel 1 si es tu primera vez; el nivel 3 es para detectives con experiencia.',
            'h_en' => 'Escape rooms online (en inglés)',
            'i_en' => 'Nuestros escape rooms online de momento solo están en inglés.',
            'h_lib' => 'Todos los casos',
            'lib' => 'Ver todos los misterios gratis',
            'faq_h' => 'Preguntas frecuentes',
            'faq' => [
                ['¿Los juegos de detectives son gratis?', 'Sí. Todos los casos de Six Clues son gratis, sin descargas y sin registro. Solo necesitas una cuenta si quieres guardar tus puntos y tu racha.'],
                ['¿Cómo funciona un caso?', 'Cada caso tiene seis pistas: declaraciones de testigos y pruebas. Abres tan pocas pistas como puedas, comparas lo que dicen con las pruebas y señalas al culpable. Cuantas menos pistas uses, más puntos ganas.'],
                ['¿Qué nivel elijo?', 'El nivel 1 es para principiantes y niños desde unos 8 años, el nivel 2 es un paso más y el nivel 3 es realmente difícil: solo puedes acusar cuando hayas abierto cuatro pistas.'],
                ['¿Hay un caso nuevo cada día?', 'Sí. Cada día se publica un nuevo misterio, y todos los casos anteriores siguen disponibles en la biblioteca.'],
            ],
        ],
        'de' => [
            'title' => 'Detektivspiele online kostenlos – Krimirätsel zum Lösen',
            'h1' => 'Kostenlose Detektivspiele und Krimirätsel online',
            'kicker' => 'Detektivspiele · kostenlos',
            'description' => 'Kostenlose Detektivspiele online auf Deutsch: Krimifälle mit sechs Hinweisen, jeden Tag ein neuer Fall und drei Schwierigkeitsstufen. Kein Download, keine Anmeldung.',
            'lead' => '<b>Six Clues hat über 200 kostenlose Krimifälle auf Deutsch</b>: Lies sechs Hinweise, finde heraus, wer lügt, und überführe den Täter. Jeden Tag ein neuer Fall, drei Stufen (leicht, mittel und richtig schwer) und 5 bis 30 Minuten pro Fall. Im Browser auf Handy, Tablet oder Computer – ohne Download und ohne Anmeldung.',
            'h_mys' => 'Die neuesten Fälle',
            'i_mys' => 'Starte mit Stufe 1, wenn du neu bist – Stufe 3 ist für erfahrene Detektive.',
            'h_en' => 'Online-Escape-Rooms (auf Englisch)',
            'i_en' => 'Unsere Online-Escape-Rooms gibt es bisher nur auf Englisch.',
            'h_lib' => 'Alle Fälle',
            'lib' => 'Alle kostenlosen Krimifälle ansehen',
            'faq_h' => 'Häufige Fragen',
            'faq' => [
                ['Sind die Detektivspiele kostenlos?', 'Ja. Alle Fälle auf Six Clues sind kostenlos, ohne Download und ohne Anmeldung. Ein Konto brauchst du nur, wenn du Punkte und Serie speichern willst.'],
                ['Wie funktioniert ein Fall?', 'Jeder Fall hat sechs Hinweise: Zeugenaussagen und Beweise. Du öffnest so wenige Hinweise wie möglich, vergleichst die Aussagen mit den Beweisen und nennst den Täter. Je weniger Hinweise, desto mehr Punkte.'],
                ['Welche Stufe soll ich wählen?', 'Stufe 1 ist für Einsteiger und Kinder ab etwa 8 Jahren, Stufe 2 ein Schritt weiter, und Stufe 3 ist richtig schwer: Du kannst erst anklagen, wenn vier Hinweise offen sind.'],
                ['Gibt es jeden Tag einen neuen Fall?', 'Ja. Jeden Tag erscheint ein neuer Krimi, und alle älteren Fälle bleiben in der Bibliothek spielbar.'],
            ],
        ],
        'fr' => [
            'title' => 'Jeux de détective en ligne gratuits – enquêtes à résoudre',
            'h1' => 'Jeux de détective et d’enquête gratuits en ligne',
            'kicker' => 'Jeux de détective · gratuit',
            'description' => 'Jeux de détective en ligne gratuits en français : des enquêtes à six indices, une nouvelle affaire chaque jour et trois niveaux de difficulté. Sans téléchargement ni inscription.',
            'lead' => '<b>Six Clues propose plus de 200 enquêtes gratuites en français</b> : lisez six indices, trouvez qui ment et désignez le coupable. Une nouvelle affaire chaque jour, trois niveaux (facile, moyen et vraiment difficile) et 5 à 30 minutes par affaire. Dans le navigateur du téléphone, de la tablette ou de l’ordinateur, sans téléchargement ni inscription.',
            'h_mys' => 'Les affaires les plus récentes',
            'i_mys' => 'Commencez par le niveau 1 si vous débutez ; le niveau 3 est pour les détectives aguerris.',
            'h_en' => 'Escape games en ligne (en anglais)',
            'i_en' => 'Nos escape games en ligne n’existent pour l’instant qu’en anglais.',
            'h_lib' => 'Toutes les affaires',
            'lib' => 'Voir toutes les enquêtes gratuites',
            'faq_h' => 'Questions fréquentes',
            'faq' => [
                ['Les jeux de détective sont-ils gratuits ?', 'Oui. Toutes les affaires de Six Clues sont gratuites, sans téléchargement ni inscription. Un compte n’est utile que pour garder vos points et votre série.'],
                ['Comment fonctionne une affaire ?', 'Chaque affaire a six indices : des témoignages et des preuves. Vous ouvrez le moins d’indices possible, comparez les déclarations aux preuves et désignez le coupable. Moins d’indices, plus de points.'],
                ['Quel niveau choisir ?', 'Le niveau 1 convient aux débutants et aux enfants dès 8 ans environ, le niveau 2 est un cran au-dessus et le niveau 3 est vraiment difficile : on ne peut accuser qu’après avoir ouvert quatre indices.'],
                ['Y a-t-il une nouvelle affaire chaque jour ?', 'Oui. Une nouvelle enquête paraît chaque jour, et toutes les anciennes restent disponibles dans la bibliothèque.'],
            ],
        ],
    ],
    'murder-mystery-for-kids' => [
        'filter' => fn($m) => (int)$m['level'] === 1 && stripos($m['crime'], 'murder') === false,
        'esc' => fn($r, $s) => (int)($r['level'] ?? 1) === 1,
        'es' => [
            'title' => 'Misterios para niños gratis – juegos de detectives para imprimir',
            'h1' => 'Juegos de misterio y detectives para niños',
            'kicker' => 'Para niños · gratis',
            'description' => 'Juegos de detectives para niños gratis: misterios sin asesinatos, con seis pistas, para jugar online o imprimir. Para niños desde unos 8 años, en casa o en clase.',
            'lead' => '<b>Misterios gratis para niños en español</b>: robos, travesuras y objetos desaparecidos, nunca asesinatos. Cada caso tiene seis pistas y se resuelve en 5 a 10 minutos. Para niños desde unos 8 años, solos o con un adulto que lea en voz alta. Online o para imprimir, sin registro.',
            'h_mys' => 'Casos de nivel 1 para niños',
            'i_mys' => 'Sin asesinatos: robos, bromas y misterios del día a día.',
            'h_en' => 'Escape rooms para niños (en inglés)',
            'i_en' => 'Nuestros escape rooms de nivel 1 son suaves y tienen pistas, pero de momento solo están en inglés.',
            'h_lib' => 'Todos los casos',
            'lib' => 'Ver todos los misterios gratis',
            'faq_h' => 'Preguntas frecuentes',
            'faq' => [
                ['¿Para qué edad son los misterios para niños?', 'Los casos de nivel 1 funcionan desde unos 8 años; los más pequeños los disfrutan con un adulto que lea en voz alta.'],
                ['¿Hay asesinatos en los casos para niños?', 'No. Los casos para niños tratan de robos, travesuras y objetos desaparecidos.'],
                ['¿Se pueden imprimir?', 'Sí. Cada caso se imprime como seis carteles de pistas, ideales para esconder por la casa o el aula.'],
                ['¿Sirven para clase?', 'Sí. Proyecta el caso en la pizarra digital o reparte las pistas por grupos. Los alumnos no necesitan cuenta.'],
            ],
        ],
        'de' => [
            'title' => 'Krimirätsel für Kinder kostenlos – Detektivspiele zum Ausdrucken',
            'h1' => 'Detektivspiele und Krimirätsel für Kinder',
            'kicker' => 'Für Kinder · kostenlos',
            'description' => 'Kostenlose Detektivspiele für Kinder: Krimirätsel ohne Mord, mit sechs Hinweisen, online oder zum Ausdrucken. Für Kinder ab etwa 8 Jahren – zu Hause oder in der Schule.',
            'lead' => '<b>Kostenlose Krimirätsel für Kinder auf Deutsch</b>: Diebstähle, Streiche und verschwundene Sachen – nie Mord. Jeder Fall hat sechs Hinweise und dauert 5 bis 10 Minuten. Für Kinder ab etwa 8 Jahren, allein oder mit einem Erwachsenen, der vorliest. Online oder zum Ausdrucken, ohne Anmeldung.',
            'h_mys' => 'Fälle der Stufe 1 für Kinder',
            'i_mys' => 'Ohne Mord: Diebstähle, Streiche und Alltagsrätsel.',
            'h_en' => 'Escape Rooms für Kinder (auf Englisch)',
            'i_en' => 'Unsere Escape Rooms der Stufe 1 sind sanft und haben eingebaute Tipps, gibt es aber bisher nur auf Englisch.',
            'h_lib' => 'Alle Fälle',
            'lib' => 'Alle kostenlosen Krimifälle ansehen',
            'faq_h' => 'Häufige Fragen',
            'faq' => [
                ['Ab welchem Alter sind die Krimirätsel für Kinder?', 'Fälle der Stufe 1 funktionieren ab etwa 8 Jahren; Jüngere spielen am besten mit einem Erwachsenen, der vorliest.'],
                ['Gibt es in den Kinderfällen Morde?', 'Nein. Die Kinderfälle drehen sich um Diebstähle, Streiche und verschwundene Sachen.'],
                ['Kann man die Rätsel ausdrucken?', 'Ja. Jeder Fall lässt sich als sechs Hinweis-Plakate ausdrucken – ideal zum Verstecken im Haus oder im Klassenzimmer.'],
                ['Eignen sie sich für den Unterricht?', 'Ja. Den Fall auf das Smartboard bringen oder die Hinweise an Gruppen verteilen. Die Kinder brauchen kein Konto.'],
            ],
        ],
        'fr' => [
            'title' => 'Enquêtes pour enfants gratuites – jeux de détective à imprimer',
            'h1' => 'Jeux d’enquête et de détective pour enfants',
            'kicker' => 'Pour les enfants · gratuit',
            'description' => 'Jeux de détective gratuits pour enfants : des enquêtes sans meurtre, à six indices, à jouer en ligne ou à imprimer. Dès 8 ans environ, à la maison ou en classe.',
            'lead' => '<b>Des enquêtes gratuites pour enfants en français</b> : vols, farces et objets disparus – jamais de meurtre. Chaque affaire a six indices et se résout en 5 à 10 minutes. Dès 8 ans environ, seul ou avec un adulte qui lit à voix haute. En ligne ou à imprimer, sans inscription.',
            'h_mys' => 'Affaires de niveau 1 pour enfants',
            'i_mys' => 'Sans meurtre : vols, farces et mystères du quotidien.',
            'h_en' => 'Escape games pour enfants (en anglais)',
            'i_en' => 'Nos escape games de niveau 1 sont doux et ont des indices intégrés, mais n’existent pour l’instant qu’en anglais.',
            'h_lib' => 'Toutes les affaires',
            'lib' => 'Voir toutes les enquêtes gratuites',
            'faq_h' => 'Questions fréquentes',
            'faq' => [
                ['À partir de quel âge ?', 'Les affaires de niveau 1 conviennent dès 8 ans environ ; les plus jeunes y jouent avec un adulte qui lit à voix haute.'],
                ['Y a-t-il des meurtres dans les enquêtes pour enfants ?', 'Non. Les affaires pour enfants parlent de vols, de farces et d’objets disparus.'],
                ['Peut-on les imprimer ?', 'Oui. Chaque affaire s’imprime en six affiches d’indices, parfaites à cacher dans la maison ou la classe.'],
                ['Peut-on les utiliser en classe ?', 'Oui. Affichez l’affaire au tableau numérique ou distribuez les indices par groupes. Les élèves n’ont pas besoin de compte.'],
            ],
        ],
    ],
    'murder-mystery-games-for-adults' => [
        'filter' => fn($m) => (int)$m['level'] === 3,
        'gn' => fn($c) => (int)($c['level'] ?? 1) >= 3,
        'es' => [
            'title' => 'Juegos de misterio para adultos gratis – asesinatos difíciles de resolver',
            'h1' => 'Juegos de misterio y asesinato para adultos',
            'kicker' => 'Para adultos · difícil · gratis',
            'description' => 'Juegos de misterio para adultos gratis: casos de asesinato difíciles con coartadas, cronologías y pistas falsas. Solo puedes acusar tras abrir cuatro pistas. Online o para imprimir.',
            'lead' => '<b>Casos de asesinato difíciles y gratis en español</b>: coartadas que se desmontan, cronologías que no cuadran y pistas falsas. En el nivel 3 solo puedes acusar cuando hayas abierto cuatro de las seis pistas, y las primeras apuntan a más de un sospechoso: adivinar no funciona. Entre 20 y 30 minutos por caso, online o impreso.',
            'h_mys' => 'Casos de nivel 3 en español',
            'i_mys' => 'Los más nuevos primero.',
            'h_en' => 'Partidas de misterio para una noche con amigos (en inglés)',
            'i_en' => 'Expedientes completos para 2–6 jugadores y 1–2½ horas. De momento solo en inglés.',
            'h_lib' => 'Todos los casos',
            'lib' => 'Ver todos los misterios gratis',
            'faq_h' => 'Preguntas frecuentes',
            'faq' => [
                ['¿Hay juegos de misterio difíciles para adultos gratis?', 'Sí. Los casos de nivel 3 de Six Clues son asesinatos con coartadas, cronologías y pistas falsas, gratis y en español, online o para imprimir.'],
                ['¿Se puede adivinar al culpable?', 'No en el nivel 3. Solo puedes acusar cuando hayas abierto cuatro pistas, y las primeras apuntan a más de un sospechoso.'],
                ['¿Cuánto dura un caso?', 'Un caso de nivel 3 lleva entre 20 y 30 minutos. Las partidas completas para grupos duran de 1 a 2½ horas.'],
                ['¿Sirve para una cena con amigos?', 'Sí. Proyectad el caso en la tele o imprimid las pistas y discutidlo juntos; al final cada uno vota al culpable.'],
            ],
        ],
        'de' => [
            'title' => 'Krimispiele für Erwachsene kostenlos – schwere Mordfälle zum Lösen',
            'h1' => 'Krimispiele und Mordfälle für Erwachsene',
            'kicker' => 'Für Erwachsene · schwer · kostenlos',
            'description' => 'Kostenlose Krimispiele für Erwachsene: schwere Mordfälle mit Alibis, Zeitleisten und falschen Fährten. Anklagen erst nach vier Hinweisen. Online oder zum Ausdrucken.',
            'lead' => '<b>Kostenlose, schwere Mordfälle auf Deutsch</b>: Alibis, die bröckeln, Zeitleisten, die nicht passen, und falsche Fährten. In Stufe 3 kannst du erst anklagen, wenn vier der sechs Hinweise offen sind – und die ersten deuten auf mehr als einen Verdächtigen. Raten funktioniert nicht. 20 bis 30 Minuten pro Fall, online oder ausgedruckt.',
            'h_mys' => 'Fälle der Stufe 3 auf Deutsch',
            'i_mys' => 'Die neuesten zuerst.',
            'h_en' => 'Krimidinner-Fälle für den Spieleabend (auf Englisch)',
            'i_en' => 'Komplette Fallakten für 2–6 Spieler und 1–2½ Stunden. Bisher nur auf Englisch.',
            'h_lib' => 'Alle Fälle',
            'lib' => 'Alle kostenlosen Krimifälle ansehen',
            'faq_h' => 'Häufige Fragen',
            'faq' => [
                ['Gibt es kostenlose schwere Krimispiele für Erwachsene?', 'Ja. Die Fälle der Stufe 3 auf Six Clues sind Mordfälle mit Alibis, Zeitleisten und falschen Fährten – kostenlos, auf Deutsch, online oder zum Ausdrucken.'],
                ['Kann man den Täter erraten?', 'Nicht in Stufe 3. Du kannst erst anklagen, wenn vier Hinweise offen sind, und die ersten deuten auf mehr als einen Verdächtigen.'],
                ['Wie lange dauert ein Fall?', 'Ein Fall der Stufe 3 dauert 20 bis 30 Minuten. Die kompletten Krimidinner-Fälle für Gruppen dauern 1 bis 2½ Stunden.'],
                ['Eignet sich das für einen Abend mit Freunden?', 'Ja. Bringt den Fall auf den Fernseher oder druckt die Hinweise aus und diskutiert gemeinsam – am Ende stimmt jeder über den Täter ab.'],
            ],
        ],
        'fr' => [
            'title' => 'Jeux d’enquête pour adultes gratuits – meurtres difficiles à résoudre',
            'h1' => 'Jeux d’enquête et murder mysteries pour adultes',
            'kicker' => 'Pour adultes · difficile · gratuit',
            'description' => 'Jeux d’enquête gratuits pour adultes : des affaires de meurtre difficiles, avec alibis, chronologies et fausses pistes. On n’accuse qu’après quatre indices. En ligne ou à imprimer.',
            'lead' => '<b>Des affaires de meurtre difficiles et gratuites en français</b> : des alibis qui s’effritent, des chronologies qui ne collent pas et des fausses pistes. Au niveau 3, on ne peut accuser qu’après avoir ouvert quatre des six indices – et les premiers désignent plus d’un suspect. Deviner ne marche pas. 20 à 30 minutes par affaire, en ligne ou imprimée.',
            'h_mys' => 'Affaires de niveau 3 en français',
            'i_mys' => 'Les plus récentes d’abord.',
            'h_en' => 'Murder parties pour une soirée entre amis (en anglais)',
            'i_en' => 'Des dossiers complets pour 2 à 6 joueurs et 1 à 2 h 30. Pour l’instant en anglais seulement.',
            'h_lib' => 'Toutes les affaires',
            'lib' => 'Voir toutes les enquêtes gratuites',
            'faq_h' => 'Questions fréquentes',
            'faq' => [
                ['Existe-t-il des jeux d’enquête difficiles et gratuits pour adultes ?', 'Oui. Les affaires de niveau 3 de Six Clues sont des meurtres avec alibis, chronologies et fausses pistes – gratuites, en français, en ligne ou à imprimer.'],
                ['Peut-on deviner le coupable ?', 'Pas au niveau 3. On ne peut accuser qu’après avoir ouvert quatre indices, et les premiers désignent plus d’un suspect.'],
                ['Combien de temps dure une affaire ?', 'Une affaire de niveau 3 dure 20 à 30 minutes. Les murder parties complètes pour groupes durent de 1 à 2 h 30.'],
                ['Est-ce adapté à une soirée entre amis ?', 'Oui. Affichez l’affaire sur la télé ou imprimez les indices et discutez ensemble ; à la fin, chacun vote pour le coupable.'],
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
    $re = $all['re'] ?? null;
    $fm = $all['filter'] ?? fn($m) => (bool)preg_match($re, $m['title'] . ' ' . $m['teaser']);
    $fe = $all['esc'] ?? ($re ? fn($r, $s) => (bool)preg_match($re, $r['title'] . ' ' . $r['teaser'] . ' ' . $s) : fn() => false);
    $fg = $all['gn'] ?? ($re ? fn($c) => (bool)preg_match($re, $c['title'] . ' ' . $c['teaser']) : fn() => false);
    $en = []; foreach (mysteries_en() as $m) $en[$m['slug']] = $m;
    $mys = array_reverse(array_values(array_filter(mysteries(), fn($m) => isset($en[$m['slug']]) && $fm($en[$m['slug']]))));
    $esc = array_filter(escape_rooms(), fn($r, $s) => empty($r['draft']) && $fe($r, $s), ARRAY_FILTER_USE_BOTH);
    $gns = array_values(array_filter(array_map('gn_case', gn_slugs()), fn($c) => $c && $fg($c)));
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
    foreach (['detective-games-online', 'murder-mystery-for-kids', 'murder-mystery-games-for-adults'] as $slug) {
        $T = landing_i18n()[$slug][lang()] ?? null; if ($T) $out[] = '<a class="btn btn-ghost" href="/' . $slug . '">' . e($T['h1']) . '</a>';
    }
    return $out ? '<section class="wrap seasonal-links"><p>' . implode(' ', $out) . '</p></section>' : '';
}
