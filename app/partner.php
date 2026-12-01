<?php
declare(strict_types=1);
/* Partner mode: two players, two devices, one case. Each player sees half of the evidence and they have to talk to solve it.
 * Mysteries: player A sees clues 1, 3, 5 – player B sees clues 2, 4, 6. Both accuse; the case is cracked only if both name the culprit.
 * Also keeps the "who brought whom" network (invites) that the admin network view draws as a tree. */

function partner_migrate(PDO $pdo, string $id, string $engine): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS pairs (
        code VARCHAR(12) NOT NULL PRIMARY KEY,
        kind VARCHAR(10) NOT NULL DEFAULT 'mystery',
        slug VARCHAR(100) NOT NULL,
        host VARCHAR(40) NOT NULL,
        mate VARCHAR(40) NULL,
        host_name VARCHAR(40) NULL,
        mate_name VARCHAR(40) NULL,
        host_guess VARCHAR(255) NULL,
        mate_guess VARCHAR(255) NULL,
        created_at DATETIME NOT NULL,
        joined_at DATETIME NULL,
        done_at DATETIME NULL,
        correct TINYINT NULL
    )$engine");
    $pdo->exec("CREATE TABLE IF NOT EXISTS invites (
        inviter VARCHAR(40) NOT NULL,
        invitee VARCHAR(40) NOT NULL,
        via VARCHAR(12) NOT NULL,
        ref VARCHAR(100) NULL,
        created_at DATETIME NOT NULL,
        PRIMARY KEY (inviter, invitee)
    )$engine");
    try { $pdo->query('SELECT shared FROM pairs LIMIT 1'); }
    catch (Throwable $e) { foreach (['shared', 'state_a', 'state_b'] as $c) $pdo->exec("ALTER TABLE pairs ADD COLUMN $c TEXT NULL"); }
}

/** Stable key for the current player: u<id> when signed in, g<guest id> otherwise. */
function me_key(bool $create = false): ?string {
    if ($u = current_user()) return 'u' . $u['id'];
    $g = guest_id($create);
    return $g ? 'g' . $g : null;
}
function key_name(?string $k, ?string $alias = null): string {
    if ($alias) return $alias;
    if ($k && $k[0] === 'u') return player_name((int)substr($k, 1));
    return 'A detective';
}
/** Remember who brought whom (first link only) and make signed-in partners friends. */
function record_invite(string $inviter, string $invitee, string $via, ?string $ref = null): void {
    if ($inviter === $invitee) return;
    try {
        $st = db()->prepare('SELECT 1 FROM invites WHERE invitee = ?'); $st->execute([$invitee]);
        if (!$st->fetchColumn()) db()->prepare('INSERT INTO invites (inviter, invitee, via, ref, created_at) VALUES (?,?,?,?,?)')->execute([$inviter, $invitee, $via, $ref, now()]);
    } catch (Throwable $e) {}
    if ($inviter[0] === 'u' && $invitee[0] === 'u') {
        $a = min((int)substr($inviter, 1), (int)substr($invitee, 1)); $b = max((int)substr($inviter, 1), (int)substr($invitee, 1));
        $st = db()->prepare('SELECT 1 FROM friends WHERE a = ? AND b = ?'); $st->execute([$a, $b]);
        if (!$st->fetchColumn()) db()->prepare('INSERT INTO friends (a, b, created_at) VALUES (?,?,?)')->execute([$a, $b, now()]);
    }
}
/** When a guest signs in, move their guest key to the user key everywhere. */
function partner_claim_guest(string $guestKey, string $userKey): void {
    foreach ([['pairs', 'host'], ['pairs', 'mate'], ['invites', 'inviter'], ['invites', 'invitee']] as [$t, $col]) {
        try { db()->prepare("UPDATE $t SET $col = ? WHERE $col = ?")->execute([$userKey, $guestKey]); } catch (Throwable $e) {}
    }
}

function pair(string $code): ?array {
    if (!preg_match('/^[A-Z0-9]{6}$/', strtoupper($code))) return null;
    $st = db()->prepare('SELECT * FROM pairs WHERE code = ?'); $st->execute([strtoupper($code)]);
    return $st->fetch() ?: null;
}
function create_pair(string $kind, string $slug): string {
    $host = me_key(true);
    do {
        $code = '';
        for ($i = 0; $i < 6; $i++) $code .= 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[random_int(0, 31)];
        $ex = db()->prepare('SELECT 1 FROM pairs WHERE code = ?'); $ex->execute([$code]);
    } while ($ex->fetchColumn());
    db()->prepare('INSERT INTO pairs (code, kind, slug, host, host_name, created_at) VALUES (?,?,?,?,?,?)')
        ->execute([$code, $kind, $slug, $host, $_SESSION['alias'] ?? null, now()]);
    return $code;
}
/** 'A' = host, 'B' = partner, null = a stranger (can join if the seat is free). */
function pair_side(array $p): ?string {
    $k = me_key();
    if ($k && $k === $p['host']) return 'A';
    if ($k && $p['mate'] && $k === $p['mate']) return 'B';
    return null;
}
/** Clue indices (0-based) each side can see. */
function pair_clues(string $side): array { return $side === 'A' ? [0, 2, 4] : [1, 3, 5]; }

/** Previous partners of the current player (most recent first), for "play again with …". */
function my_partners(int $limit = 6): array {
    $k = me_key(); if (!$k) return [];
    $st = db()->prepare("SELECT CASE WHEN host = ? THEN mate ELSE host END k, CASE WHEN host = ? THEN mate_name ELSE host_name END n, MAX(created_at) t, COUNT(*) games
                         FROM pairs WHERE (host = ? OR mate = ?) AND mate IS NOT NULL GROUP BY 1, 2 ORDER BY t DESC LIMIT " . (int)$limit);
    $st->execute([$k, $k, $k, $k]);
    return $st->fetchAll();
}

/** Who-brought-whom tree for the admin: roots are players nobody invited. */
function invite_tree(): array {
    $rows = db()->query('SELECT inviter, invitee, via, created_at FROM invites ORDER BY created_at')->fetchAll();
    $kids = []; $has = [];
    foreach ($rows as $r) { $kids[$r['inviter']][] = $r; $has[$r['invitee']] = true; }
    $roots = array_values(array_filter(array_keys($kids), fn($k) => !isset($has[$k])));
    return [$roots, $kids];
}
