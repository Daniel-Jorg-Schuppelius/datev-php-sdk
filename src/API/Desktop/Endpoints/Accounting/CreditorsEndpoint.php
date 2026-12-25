<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CreditorsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\BatchResponses\BatchResponseMessage;
use Datev\Entities\Accounting\Creditors\{Creditor, CreditorID, Creditors};
use InvalidArgumentException;

class CreditorsEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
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

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/creditors";
    }

    public function get(?ID $id = null): ?Creditor {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $creditorId = null): ?Creditor {
        if (is_null($creditorId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Creditor ID is required');
        }

        return $this->logDebugWithTimer(function () use ($creditorId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($creditorId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Creditor::fromJson($response, self::$logger);
        }, "Fetching Creditor (ID: {$creditorId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Creditors {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Creditors::fromJson($response, self::$logger);
        }, 'Searching Creditors');
    }

    public function create(Creditor $creditor): ?CreditorID {
        return $this->logDebugWithTimer(function () use ($creditor) {
            $id = $this->createObject($this->getBaseUrl(), $creditor);

            return $id === null ? null : new CreditorID($id);
        }, 'Creating Creditor');
    }

    public function update(ID $id, Creditor $creditor): bool {
        return $this->logDebugWithTimer(fn () => $this->updateObject("{$this->getBaseUrl()}/{$this->pathSegment($id->toString())}", $creditor, $id), "Updating Creditor (ID: {$id->toString()})");
    }

    public function updateBatch(Creditors $creditors): ?BatchResponseMessage {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->getBaseUrl(), $creditors), 'Updating Creditors');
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
        }, 'Fetching next available Creditor number');
    }
}
