<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TermsOfPaymentEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\TermsOfPayment\{TermOfPayment, TermOfPaymentID, TermsOfPayment};
use InvalidArgumentException;

class TermsOfPaymentEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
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

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/terms-of-payment";
    }

    public function get(?ID $id = null): ?TermOfPayment {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $termId = null): ?TermOfPayment {
        if (is_null($termId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Term of Payment ID is required');
        }

        return $this->logDebugWithTimer(function () use ($termId) {
            $response = parent::getContents([], [], "{$this->getBaseUrl()}/{$this->pathSegment($termId)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TermOfPayment::fromJson($response, self::$logger);
        }, "Fetching TermOfPayment (ID: {$termId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?TermsOfPayment {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TermsOfPayment::fromJson($response, self::$logger);
        }, 'Searching TermsOfPayment');
    }

    public function create(TermOfPayment $termOfPayment): ?TermOfPaymentID {
        return $this->logDebugWithTimer(function () use ($termOfPayment) {
            $id = $this->createObject($this->getBaseUrl(), $termOfPayment);

            return $id === null ? null : new TermOfPaymentID($id);
        }, 'Creating TermOfPayment');
    }

    public function update(ID $id, TermOfPayment $termOfPayment): bool {
        return $this->logDebugWithTimer(fn () => $this->updateObject("{$this->getBaseUrl()}/{$this->pathSegment($id->toString())}", $termOfPayment, $id), "Updating TermOfPayment (ID: {$id->toString()})");
    }
}
