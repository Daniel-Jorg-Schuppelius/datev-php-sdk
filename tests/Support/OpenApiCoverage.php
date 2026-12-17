<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenApiCoverage.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Support;

use Datev\API\Online\OnlineService;

/**
 * Welche Operationen der Spezifikationen das SDK erreicht; gemeinsame Zählung für
 * OpenApiPathTest und tools/OpenApiCoverageAnalyzer.php. Schlüssel "<Domäne>: METHOD /pfad",
 * Domäne ist der Schlüssel von OpenApiSpecs::DESKTOP bzw. der Name des OnlineService-Falls.
 */
final class OpenApiCoverage {
    /** Endpunkte eines Dienstes, die unverändert einen weiteren bedienen (eAU-Sandbox: eigene Spec, gleiche Pfade). */
    public const SAME_ENDPOINTS = [
        'HrEau' => ['HrEauSandbox'],
    ];

    private const METHODS = ['get', 'post', 'put', 'patch', 'delete'];

    /**
     * @return array<string, 'Desktop'|'Online'>
     */
    public static function domains(): array {
        $domains = array_fill_keys(array_keys(OpenApiSpecs::DESKTOP), 'Desktop');
        foreach (OnlineService::cases() as $service) {
            $domains[$service->name] = 'Online';
        }

        return $domains;
    }

    /**
     * @return array<string, true>
     */
    public static function specOperations(): array {
        $operations = [];
        foreach (array_keys(self::domains()) as $domain) {
            foreach (OpenApiSpecs::load(OpenApiSpecs::forDomain($domain))['paths'] ?? [] as $path => $methods) {
                foreach (array_keys($methods) as $method) {
                    if (in_array($method, self::METHODS, true)) {
                        $operations[$domain . ': ' . strtoupper($method) . ' ' . $path] = true;
                    }
                }
            }
        }

        return $operations;
    }

    /**
     * @return array<string, true>
     */
    public static function coveredOperations(): array {
        $titles = [];
        foreach (array_keys(OpenApiSpecs::DESKTOP) as $domain) {
            $titles[OpenApiSpecs::load(OpenApiSpecs::desktop($domain))['info']['title'] ?? ''] = $domain;
        }

        $covered = [];
        foreach (['Desktop', 'Online'] as $kind) {
            foreach (OpenApiProbe::calls($kind) as $call) {
                if ($call['template'] === null) {
                    continue;
                }
                $domain = $kind === 'Desktop'
                    ? ($titles[$call['template']['spec']['info']['title'] ?? ''] ?? '?')
                    : explode('\\', $call['endpoint'])[0];
                $operation = $call['template']['method'] . ' ' . $call['template']['path'];
                $covered["{$domain}: {$operation}"] = true;
                foreach (self::SAME_ENDPOINTS[$domain] ?? [] as $alias) {
                    $covered["{$alias}: {$operation}"] = true;
                }
            }
        }

        return $covered;
    }
}
