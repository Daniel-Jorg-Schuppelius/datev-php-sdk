<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DebitorsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\BatchResponses\BatchResponseMessage;
use Datev\Entities\Accounting\Debitors\{Debitor, DebitorID, Debitors};
use InvalidArgumentException;

class DebitorsEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

    // Die Kontonummer ist die ID; laut Spec darf account_number weder im POST noch im PUT stehen.
    protected array $serverOwnedFields = ['account_number'];

    protected ID $clientId;
    protected ID $fiscalYearId;

    public function setClientId(ID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setFiscalYearId(ID $fiscalYearId): void {
        $this->fiscalYearId = $fiscalYearId;
    }

    protected function getBaseUrl(): string {
        if (!isset($this->clientId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        if (!isset($this->fiscalYearId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Fiscal Year ID is required');
        }

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/debitors";
    }

    public function get(?ID $id = null): ?Debitor {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $debitorId = null): ?Debitor {
        if (is_null($debitorId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Debitor ID is required');
        }

        return $this->logDebugWithTimer(function () use ($debitorId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($debitorId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Debitor::fromJson($response, self::$logger);
        }, "Fetching Debitor (ID: {$debitorId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Debitors {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Debitors::fromJson($response, self::$logger);
        }, 'Searching Debitors');
    }

    public function create(Debitor $debitor): ?DebitorID {
        return $this->logDebugWithTimer(function () use ($debitor) {
            $id = $this->createObject($this->getBaseUrl(), $debitor);

            return $id === null ? null : new DebitorID($id);
        }, 'Creating Debitor');
    }

    public function update(ID $id, Debitor $debitor): bool {
        return $this->logDebugWithTimer(fn () => $this->updateObject("{$this->getBaseUrl()}/{$this->pathSegment($id->toString())}", $debitor, $id), "Updating Debitor (ID: {$id->toString()})");
    }

    public function updateBatch(Debitors $debitors): ?BatchResponseMessage {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->getBaseUrl(), $debitors), 'Updating Debitors');
    }

    public function getNextAvailable(?int $startAt = null): ?int {
        return $this->logDebugWithTimer(function () use ($startAt) {
            $url = "{$this->getBaseUrl()}/next-available";
            if ($startAt !== null) {
                $url .= "?start-at={$startAt}";
            }

            $response = parent::getContents([], [], $url);

            if (empty($response) || $response === '[]') {
                return null;
            }

            $data = json_decode($response, true);
            return $data['account_number'] ?? null;
        }, 'Fetching next available Debitor number');
    }
}
