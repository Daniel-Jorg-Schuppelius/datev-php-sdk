<?php
/*
 * Created on   : Fri Jul 03 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : BinaryDocument.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\Common\Documents;

use Psr\Http\Message\ResponseInterface;

/**
 * Binäres Download-Dokument (z. B. PDF/ZIP aus hr:payrollreports)
 * inkl. Content-Type und Dateiname aus dem Content-Disposition-Header.
 *
 * Der Dateiname stammt aus der Antwort und ist nicht vertrauenswürdig: fromResponse() entfernt
 * Pfadanteile und Steuerzeichen, prüft aber weder Endung noch Länge.
 */
final class BinaryDocument {
    public function __construct(
        public readonly string $content,
        public readonly string $contentType,
        public readonly ?string $filename = null
    ) {}

    public static function fromResponse(ResponseInterface $response): self {
        return new self(
            (string) $response->getBody(),
            $response->getHeaderLine('Content-Type'),
            self::filename($response->getHeaderLine('Content-Disposition'))
        );
    }

    public function getSize(): int {
        return strlen($this->content);
    }

    /**
     * Schreibt den Inhalt in eine Datei.
     */
    public function saveTo(string $path): bool {
        return file_put_contents($path, $this->content) !== false;
    }

    /**
     * filename* (RFC 6266/8187, prozentkodiert) geht filename vor. Ohne Pfad und Steuerzeichen,
     * null, wenn kein Name übrig bleibt.
     */
    private static function filename(string $disposition): ?string {
        if (preg_match('/filename\*\s*=\s*"?([\w-]+)\'[^\']*\'([^";\s]+)/i', $disposition, $match) === 1) {
            $filename = rawurldecode($match[2]);
            if (strcasecmp($match[1], 'ISO-8859-1') === 0) {
                $filename = mb_convert_encoding($filename, 'UTF-8', 'ISO-8859-1');
            }
        } elseif (preg_match('/filename\s*=\s*(?:"((?:[^"\\\\]|\\\\.)*)"|([^";\s]+))/i', $disposition, $match) === 1) {
            $filename = $match[2] ?? preg_replace('/\\\\(["\\\\])/', '$1', $match[1]);
        } else {
            return null;
        }

        $filename = basename(str_replace('\\', '/', (string) $filename));
        $filename = trim((string) preg_replace('/[\x00-\x1F\x7F]/', '', mb_scrub($filename, 'UTF-8')));

        return in_array($filename, ['', '.', '..'], true) ? null : $filename;
    }
}
