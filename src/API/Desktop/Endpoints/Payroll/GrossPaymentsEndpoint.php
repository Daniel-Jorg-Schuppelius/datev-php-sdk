<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : GrossPaymentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\BatchResponse\Succeeded\CreatedID;
use Datev\Entities\Payroll\GrossPayments\{GrossPayment, GrossPayments};
use InvalidArgumentException;

class GrossPaymentsEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'gross-payments';

    /**
     * @deprecated Die DATEV-Spezifikation kennt diesen Pfad nicht; der Einzelabruf geht nur je Mitarbeiter: getForEmployee().
     */
    public function get(?ID $id = null): ?GrossPayment {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return GrossPayment::fromJson($response, self::$logger);
        }, "Fetching GrossPayment (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?GrossPayments {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return GrossPayments::fromJson($response, self::$logger);
        }, "Searching GrossPayments");
    }

    public function updateBatch(GrossPayments $grossPayments): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->resourceUrl(), $grossPayments), 'Updating GrossPayments');
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?GrossPayments {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return GrossPayments::fromJson($response, self::$logger);
        }, "Searching GrossPayments for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?GrossPayment {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return GrossPayment::fromJson($response, self::$logger);
        }, "Fetching GrossPayment (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function createForEmployee(ID $employeeId, GrossPayment $grossPayment): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->employeeUrl($employeeId), $grossPayment), "Creating GrossPayment for Employee (ID: {$employeeId->toString()})");
    }

    public function updateForEmployee(ID $employeeId, ID $id, GrossPayment $grossPayment): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id, $grossPayment) {
            return parent::putContents(self::payload($grossPayment), [], $this->employeeUrl($employeeId, $id), 204) === 'success';
        }, "Updating GrossPayment (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function updateBatchForEmployee(ID $employeeId, GrossPayments $grossPayments): ?BatchResponse {
        return $this->logDebugWithTimer(fn () => $this->updateObjects($this->employeeUrl($employeeId), $grossPayments), "Updating GrossPayments for Employee (ID: {$employeeId->toString()})");
    }
}
