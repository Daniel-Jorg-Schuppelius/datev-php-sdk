<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SerbiaEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use DateTimeInterface;
use Datev\Entities\Online\SmartTransfer\Serbia\{SerbiaActions, SerbiaDocuments};

/**
 * Serbisches E-Rechnungssystem SEF (/Gov/Serbia/Documents/…). Welche Liste und
 * welche Aktionen es gibt, hängt von der Richtung ab.
 */
abstract class SerbiaEndpointAbstract extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Gov/Serbia/Documents';

    protected function fetchDocuments(string $resource, DateTimeInterface|string|null $modified, ?string $matchField): ?SerbiaDocuments {
        return $this->logDebugWithTimer(function () use ($resource, $modified, $matchField) {
            $query = [
                'modified' => $modified instanceof DateTimeInterface ? $modified->format(DateTimeInterface::ATOM) : $modified,
                'matchField' => $matchField,
            ];
            $body = $this->apiRequest('GET', self::withQuery("{$this->getEndpointUrl()}/{$resource}", $query));

            return $body === null ? null : SerbiaDocuments::fromJson($body, self::$logger);
        }, "Fetching SmartTransfer Serbia documents ({$resource})");
    }

    /**
     * Die Aktion geht an das staatliche System; nach verlorener Antwort wird sie nicht
     * wiederholt.
     */
    protected function postActions(string $resource, SerbiaActions $actions): ?SerbiaActions {
        return $this->logDebugWithTimer(function () use ($resource, $actions) {
            $body = $this->apiRequest('POST', "{$this->getEndpointUrl()}/{$resource}", ['json' => self::payload($actions), 'retry_non_idempotent' => false]);

            return $body === null ? null : SerbiaActions::fromJson($body, self::$logger);
        }, "Posting SmartTransfer Serbia action {$resource} ({$actions->count()} documents)");
    }
}
