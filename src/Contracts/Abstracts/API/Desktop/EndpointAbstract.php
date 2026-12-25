<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Desktop;

use APIToolkit\API\Pagination\LinkHeader;
use APIToolkit\Contracts\Abstracts\API\EndpointAbstract as APIEndpointAbstract;
use Datev\Contracts\Traits\ChecksPayload;
use Psr\Http\Message\ResponseInterface;

abstract class EndpointAbstract extends APIEndpointAbstract {
    use ChecksPayload;

    /** DATEV liest Listen nur als wiederholten Schlüssel, Wahrheitswerte nur als true/false. */
    protected bool $openApiQuery = true;

    /**
     * Ohne endpointSuffix: den hängt jeder Endpunkt selbst an.
     */
    protected function getEndpointUrl(): string {
        return "{$this->getServiceUrl()}/{$this->endpoint}";
    }

    /**
     * Basispfad des Dienstes für Ressourcen neben $endpoint (z. B. /addressees/deletion-log).
     */
    protected function getServiceUrl(): string {
        return "/datev/api/{$this->endpointPrefix}";
    }

    /**
     * Legt per POST an. Nie wiederholt: Kam nur die Antwort nicht an, legte ein zweiter
     * Versuch das Objekt doppelt an. Die ID des neuen Objekts nennt DATEV im Link-Header
     * (Selbstverweis) oder im Location-Header.
     *
     * @param array<int|string, mixed> $payload
     * @param int|array<int, int> $statusCode
     * @return array{body: string, id: string|null} Body ("success" bei 204) und ID des neuen Objekts
     */
    protected function createResource(string $urlPath, array $payload, int|array $statusCode): array {
        $response = $this->client->post($urlPath, ['json' => $payload, 'retry_non_idempotent' => false]);
        $body = $this->handleResponse($response, $statusCode);

        return ['body' => $body, 'id' => self::createdId($response)];
    }

    private static function createdId(ResponseInterface $response): ?string {
        $link = $response->getHeaderLine('Link');
        if ($link === '') {
            $url = $response->getHeaderLine('Location');
        } else {
            $links = LinkHeader::parse($link);
            $url = $links['self'] ?? (reset($links) ?: trim($link, " \t<>"));
        }

        $id = rawurldecode(basename((string) parse_url($url, PHP_URL_PATH)));

        return $id === '' ? null : $id;
    }

}
