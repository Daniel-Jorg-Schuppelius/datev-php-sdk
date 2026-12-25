<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountsReceivableEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\Accounting\AccountsReceivable\{AccountReceivable, AccountsReceivable};
use InvalidArgumentException;

class AccountsReceivableEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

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

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/accounts-receivable";
    }

    public function get(?ID $id = null): ?AccountReceivable {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $openItemId = null): ?AccountReceivable {
        if (is_null($openItemId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Open Item ID is required');
        }

        return $this->logDebugWithTimer(function () use ($openItemId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($openItemId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return AccountReceivable::fromJson($response, self::$logger);
        }, "Fetching OpenItem (ID: {$openItemId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?AccountsReceivable {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return AccountsReceivable::fromJson($response, self::$logger);
        }, 'Searching OpenItems (Accounts Receivable)');
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function searchCondensed(array $queryParams = [], array $options = []): ?AccountsReceivable {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getBaseUrl()}/condense");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return AccountsReceivable::fromJson($response, self::$logger);
        }, 'Searching OpenItems (Accounts Receivable Condensed)');
    }
}
