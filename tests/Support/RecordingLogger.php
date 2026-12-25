<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : RecordingLogger.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Support;

use Psr\Log\AbstractLogger;
use Stringable;

/**
 * Sammelt Meldungen samt Kontext, damit ein Test prüfen kann, was im Log steht und was nicht.
 */
final class RecordingLogger extends AbstractLogger {
    private string $text = '';

    /**
     * @param array<array-key, mixed> $context
     */
    public function log(mixed $level, string|Stringable $message, array $context = []): void {
        $this->text .= $message . ' ' . print_r($context, true) . PHP_EOL;
    }

    public function text(): string {
        return $this->text;
    }
}
