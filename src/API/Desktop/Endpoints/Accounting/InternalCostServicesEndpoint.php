<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : InternalCostServicesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Contracts\Interfaces\API\PostableEndpointInterface;
use Datev\Entities\Accounting\InternalCostServices\InternalCostService;
use InvalidArgumentException;

class InternalCostServicesEndpoint extends EndpointAbstract implements PostableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

    protected ID $clientId;
    protected ID $fiscalYearId;
    protected ID $costSystemId;

    public function get(?ID $id = null): ?InternalCostService {
        return null;
    }

    public function setClientId(ID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setFiscalYearId(ID $fiscalYearId): void {
        $this->fiscalYearId = $fiscalYearId;
    }

    public function setCostSystemId(ID $costSystemId): void {
        $this->costSystemId = $costSystemId;
    }

    protected function getBaseUrl(): string {
        if (!isset($this->clientId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        if (!isset($this->fiscalYearId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Fiscal Year ID is required');
        }

        if (!isset($this->costSystemId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Cost System ID is required');
        }

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/cost-systems/{$this->pathSegment($this->costSystemId->toString())}/internal-cost-services";
    }

    /**
     * DATEV bestätigt mit 200 (Hinweise vorhanden) oder 204 und beschreibt für beide keinen Body.
     * null ist deshalb der Normalfall nach einer erfolgreichen Buchung; ein Fehler endet als Ausnahme.
     *
     * @param \APIToolkit\Contracts\Interfaces\NamedEntityInterface $data
     */
    public function create($data): ?InternalCostService {
        return $this->logDebugWithTimer(function () use ($data) {
            parent::postContents(self::payload($data), ['retry_non_idempotent' => false], $this->getBaseUrl(), [200, 204]);

            return null;
        }, 'Creating InternalCostService');
    }
}
