<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Contracts\Interfaces\NamedValueInterface;
use CommonToolkit\Helper\Data\NumberHelper;
use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;
use Psr\Log\LoggerInterface;
use SensitiveParameter;

/**
 * Basis für DATEV SmartTransfer (b4value.net TRAFFIQX®), eingehend wie ausgehend.
 *
 * Neben der DATEV-Anmeldung verlangt der Dienst den TRAFFIQX-API-Schlüssel des
 * SmartTransfer-Kontos im Header X-API-Key. Ohne Schlüssel geht kein Request hinaus;
 * im Log schwärzt der api-toolkit den Header.
 */
abstract class SmartTransferEndpointAbstract extends EndpointAbstract {
    private string $apiKey;

    public function __construct(ApiClientInterface $client, #[SensitiveParameter] string $apiKey = '', ?LoggerInterface $logger = null) {
        parent::__construct($client, $logger);
        $this->apiKey = $apiKey;
    }

    public function setApiKey(#[SensitiveParameter] string $apiKey): void {
        $this->apiKey = $apiKey;
    }

    /**
     * @param array<string, string> $headers
     * @return array<string, string>
     */
    protected function apiHeaders(array $headers = []): array {
        if ($this->apiKey === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'The SmartTransfer API key (X-API-Key) is required (Class: ' . static::class . ')');
        }

        return ['X-API-Key' => $this->apiKey] + $headers;
    }

    /**
     * Request mit X-API-Key; liefert den Body, bei leerer Antwort null.
     *
     * @param array<string, mixed> $options
     * @param int|array<int, int> $expectedStatusCodes
     */
    protected function apiRequest(string $method, string $urlPath, array $options = [], int|array $expectedStatusCodes = 200): ?string {
        $options['headers'] = $this->apiHeaders($options['headers'] ?? []);
        $body = (string) $this->requestResponse($method, $urlPath, $options, $expectedStatusCodes)->getBody();

        return trim($body) === '' ? null : $body;
    }

    /**
     * Multipart-Upload mit X-API-Key; ein Upload legt an und wird nie wiederholt.
     *
     * @param array<int, array<string, mixed>> $multipart
     * @param int|array<int, int> $expectedStatusCodes
     */
    protected function apiUpload(string $urlPath, array $multipart, int|array $expectedStatusCodes = [200, 201]): ?string {
        $body = (string) $this->postMultipartRequest($multipart, $urlPath, $expectedStatusCodes, $this->apiHeaders(), ['retry_non_idempotent' => false])->getBody();

        return trim($body) === '' ? null : $body;
    }

    /**
     * Ein Multipart-Teil je Datei, alle unter demselben Namen.
     *
     * @param array<int, array{contents: string|StreamInterface, filename: string}> $files
     * @return array<int, array<string, mixed>>
     */
    protected static function fileParts(string $name, array $files): array {
        return array_map(static fn (array $file): array => ['name' => $name, 'contents' => $file['contents'], 'filename' => $file['filename']], array_values($files));
    }

    /**
     * GET mit OData-Abfrage.
     */
    protected function fetchList(string $urlPath, ?ODataQuery $query): ?string {
        return $this->apiRequest('GET', self::withQuery($urlPath, $query?->toQuery() ?? []));
    }

    /**
     * Pflichtwert (ID oder Name) als Pfadsegment.
     */
    protected function idSegment(NamedValueInterface|int|string|null $id, string $label = 'Document-ID'): string {
        $value = match (true) {
            $id === null => '',
            is_int($id) => (string) $id,
            default => self::idToString($id),
        };

        if ($value === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, "{$label} is required");
        }

        return self::pathSegment($value);
    }

    /**
     * Viele Aktionen antworten mit einer bloßen Ganzzahl, als JSON oder text/plain.
     */
    protected static function toInt(?string $body): ?int {
        return $body === null ? null : NumberHelper::toIntOrNull(json_decode($body, true) ?? $body);
    }
}
