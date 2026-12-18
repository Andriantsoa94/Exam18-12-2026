<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$echecs = 0;
$total = 0;

function verifier(string $nom, mixed $attendu, mixed $obtenu): void
{
    global $echecs, $total;
    $total++;
    if ($obtenu === $attendu) {
        echo "OK   - {$nom}\n";
    } else {
        $echecs++;
        echo "FAIL - {$nom} (attendu=" . json_encode($attendu) . ", obtenu=" . json_encode($obtenu) . ")\n";
    }
}

function bilan(): never
{
    global $echecs, $total;
    echo "\nTotal : " . ($total - $echecs) . "/{$total} tests reussis.\n";
    exit($echecs > 0 ? 1 : 0);
}
