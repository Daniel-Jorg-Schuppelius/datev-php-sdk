<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiSpecs.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Support;

use Datev\API\Online\OnlineService;

/**
 * Findet die Spezifikationen unter docs/OpenAPI über ihr Präfix, damit ein
 * Versionswechsel keinen Code ändert. Auf das Präfix muss die Versionsnummer
 * folgen: "hr_exchange-" trifft "hr_exchange-1.0.33.json", nicht
 * "hr_exchange-health-1.0.26.json".
 */
final class OpenApiSpecs {
    /** Präfixe der Desktop-Spezifikationen; der Name der Benutzerverwaltung enthält einen Halbgeviertstrich. */
    public const DESKTOP = [
        'Accounting' => 'Accounting-',
        'ClientMasterData' => 'Client Master Data-',
        'Diagnostics' => 'Diagnostics and Functional Tests-',
        'DocumentManagement' => 'document management-',
        'IdentityAndAccessManagement' => "Identity and Access Management \u{2013} User Administration-",
        'Law' => 'Law-',
        'OrderManagement' => 'Order Management-',
        'Payroll' => 'Payroll-',
        'PublicSector' => 'Public Sector - Citizen Portal-',
    ];

    public static function root(): string {
        return dirname(__DIR__, 2) . '/docs/OpenAPI';
    }

    /**
     * Desktop-Domäne (Schlüssel von DESKTOP) oder Online-Dienst (Name des OnlineService-Falls),
     * wie in der Baseline der fehlenden Operationen.
     */
    public static function forDomain(string $domain): ?string {
        if (array_key_exists($domain, self::DESKTOP)) {
            return self::desktop($domain);
        }

        foreach (OnlineService::cases() as $service) {
            if ($service->name === $domain) {
                return self::online($service);
            }
        }

        return null;
    }

    public static function desktop(string $domain): ?string {
        return self::find('Desktop', self::DESKTOP[$domain] ?? null);
    }

    public static function online(OnlineService $service): ?string {
        return self::find('Online', $service->specFilePattern());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function load(?string $file): ?array {
        if ($file === null) {
            return null;
        }

        $spec = json_decode((string) file_get_contents($file), true);

        return is_array($spec) ? $spec : null;
    }

    private static function find(string $kind, ?string $prefix): ?string {
        if ($prefix === null) {
            return null;
        }

        $matches = array_values(array_filter(
            glob(self::root() . "/{$kind}/" . self::globEscape($prefix) . '*.json') ?: [],
            static fn (string $file): bool => ctype_digit(substr(basename($file), strlen($prefix), 1))
        ));

        usort($matches, static fn (string $a, string $b): int => version_compare(self::version($a, $prefix), self::version($b, $prefix)));

        return $matches === [] ? null : end($matches);
    }

    private static function version(string $file, string $prefix): string {
        return substr(basename($file, '.json'), strlen($prefix));
    }

    private static function globEscape(string $prefix): string {
        return (string) preg_replace('/[\[\]*?]/', '\\\\$0', $prefix);
    }
}
