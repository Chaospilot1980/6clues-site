<?php
// Usage: php tools/i18n_segs.php <slug>... → JSON {slug: [segments...]} of the English text that needs translating.
require __DIR__ . '/../app/i18n.php';
$all = require __DIR__ . '/../app/mysteries.php'; $out = [];
foreach (array_slice($argv, 1) as $s) foreach ($all as $m) if ($m['slug'] === $s) $out[$s] = ['hash' => i18n_hash($m), 'seg' => array_keys(i18n_segments($m))];
echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
