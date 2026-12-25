<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TraffiqxScopedEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Contracts\Interfaces\NamedValueInterface;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Stringable;

/**
 * Basisklasse für traffiqx:invoice unterhalb von /traffiqx-clients/{traffiqx_id}.
 *
 * Jede Operation verlangt den Header X-App-Display-Name; er wird gesendet,
 * sobald er hier gesetzt ist (alternativ als Standard-Header am Client).
 */
abstract class TraffiqxScopedEndpointAbstract extends EndpointAbstract {
    protected string $endpoint = 'traffiqx-clients/{traffiqx-id}';

    protected NamedValueInterface|Stringable|string $traffiqxId;

    protected string $appDisplayName;

    public function __construct(ApiClientInterface $client, NamedValueInterface|Stringable|string $traffiqxId = '', string $appDisplayName = '', ?LoggerInterface $logger = null) {
        parent::__construct($client, $logger);
        $this->traffiqxId = $traffiqxId;
        $this->appDisplayName = $appDisplayName;
    }

    public function getTraffiqxId(): NamedValueInterface|Stringable|string {
        return $this->traffiqxId;
    }

    public function setTraffiqxId(NamedValueInterface|Stringable|string $traffiqxId): void {
        $this->traffiqxId = $traffiqxId;
    }

    public function getAppDisplayName(): string {
        return $this->appDisplayName;
    }

    public function setAppDisplayName(string $appDisplayName): void {
        $this->appDisplayName = $appDisplayName;
    }

    protected function getEndpointUrl(): string {
        $traffiqxId = self::idToString($this->traffiqxId);

        if ($traffiqxId === '') {
            self::logErrorAndThrow(InvalidArgumentException::class, 'TRAFFIQX-ID is required (Class: ' . static::class . ')');
        }

        return rtrim(str_replace('{traffiqx-id}', self::pathSegment($traffiqxId), parent::getEndpointUrl()), '/');
    }

    /**
     * @param array<string, string> $headers
     * @return array<string, string>
     */
    protected function withAppHeader(array $headers = []): array {
        return $this->appDisplayName === '' ? $headers : $headers + ['X-App-Display-Name' => $this->appDisplayName];
    }

    /**
     * Pflicht-ID eines Dokuments als Pfadsegment.
     */
    protected function documentSegment(NamedValueInterface|Stringable|string $documentId): string {
        $id = self::idToString($documentId);
        if ($id === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Document-ID is required');
        }

        return self::pathSegment($id);
    }
}
