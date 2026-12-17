#!/usr/bin/env php
<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiCoverageAnalyzer.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

// Zählt Operationen (Methode + Pfad) der Spezifikationen unter docs/OpenAPI, die das SDK
// tatsächlich aufruft. Gleiche Zählung wie tests/API/OpenApiPathTest.php (Tests\Support\OpenApiCoverage).

require dirname(__DIR__) . '/vendor/autoload.php';

use Tests\Support\{OpenApiCoverage, OpenApiSpecs};

$options = getopt('', ['type:', 'all', 'missing', 'json:', 'md:', 'help']);

if (isset($options['help'])) {
    echo <<<'HELP'
        DATEV PHP SDK – OpenAPI-Abdeckung je Operation

        Aufruf: php tools/OpenApiCoverageAnalyzer.php [Optionen]

          --type=TYPE   nur Desktop oder Online (Standard: beide)
          --all         beide Arten (Standard, für ältere Aufrufe)
          --missing     fehlende Operationen je Domäne auflisten
          --json=FILE   Bericht als JSON schreiben
          --md=FILE     Bericht als Markdown schreiben
          --help        diese Hilfe

        Exit-Code 1, wenn eine Operation fehlt.

        HELP;
    exit(0);
}

$types = isset($options['type']) && !isset($options['all']) ? array_map(static fn (string $type): string => ucfirst(strtolower($type)), (array) $options['type']) : ['Desktop', 'Online'];
$specOperations = OpenApiCoverage::specOperations();
$covered = OpenApiCoverage::coveredOperations();

$report = [];
foreach (OpenApiCoverage::domains() as $domain => $kind) {
    if (!in_array($kind, $types, true)) {
        continue;
    }

    $prefix = "{$domain}: ";
    $operations = array_values(array_filter(array_keys($specOperations), static fn (string $key): bool => str_starts_with($key, $prefix)));
    $missing = array_values(array_filter($operations, static fn (string $key): bool => !isset($covered[$key])));
    $spec = OpenApiSpecs::forDomain($domain);

    $report[$domain] = [
        'kind' => $kind,
        'spec' => $spec === null ? null : basename($spec),
        'operations' => count($operations),
        'covered' => count($operations) - count($missing),
        'missing' => array_map(static fn (string $key): string => substr($key, strlen($prefix)), $missing),
    ];
}

$percent = static fn (int $covered, int $total): string => $total === 0 ? '–' : number_format(100 * $covered / $total, 1) . ' %';
$totalOperations = array_sum(array_column($report, 'operations'));
$totalCovered = array_sum(array_column($report, 'covered'));

$domainWidth = max(array_map('mb_strlen', [...array_keys($report), 'Domäne']));
$specWidth = max(array_map(static fn (array $row): int => mb_strlen($row['spec'] ?? '(keine)'), [...array_values($report), ['spec' => 'Spezifikation']]));
$pad = static fn (string $text, int $width): string => $text . str_repeat(' ', max(0, $width - mb_strlen($text)));

echo $pad('Art', 8), ' ', $pad('Domäne', $domainWidth), ' ', $pad('Spezifikation', $specWidth), '  Abgedeckt     Quote', "\n";
foreach ($report as $domain => $row) {
    printf("%s %s %s  %4d/%-4d %9s\n", $pad($row['kind'], 8), $pad($domain, $domainWidth), $pad($row['spec'] ?? '(keine)', $specWidth), $row['covered'], $row['operations'], $percent($row['covered'], $row['operations']));
    if (isset($options['missing'])) {
        foreach ($row['missing'] as $operation) {
            echo "           fehlt: {$operation}\n";
        }
    }
}
printf("\nGesamt: %d von %d Operationen (%s)\n", $totalCovered, $totalOperations, $percent($totalCovered, $totalOperations));

if (isset($options['json'])) {
    file_put_contents((string) $options['json'], json_encode(['domains' => $report, 'operations' => $totalOperations, 'covered' => $totalCovered], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n");
}

if (isset($options['md'])) {
    $md = "# OpenAPI-Abdeckung\n\n| Art | Domäne | Spezifikation | Abgedeckt | Quote |\n| --- | --- | --- | ---: | ---: |\n";
    foreach ($report as $domain => $row) {
        $md .= "| {$row['kind']} | {$domain} | " . ($row['spec'] ?? '–') . " | {$row['covered']}/{$row['operations']} | " . $percent($row['covered'], $row['operations']) . " |\n";
    }
    $md .= "\n**Gesamt:** {$totalCovered} von {$totalOperations} Operationen (" . $percent($totalCovered, $totalOperations) . ")\n";
    foreach ($report as $domain => $row) {
        if ($row['missing'] !== []) {
            $md .= "\n## Fehlend: {$domain}\n\n" . implode('', array_map(static fn (string $operation): string => "- `{$operation}`\n", $row['missing']));
        }
    }
    file_put_contents((string) $options['md'], $md);
}

exit($totalCovered === $totalOperations ? 0 : 1);
