<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : VocationalTrainingsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\BatchResponse\Succeeded\CreatedID;
use Datev\Entities\Payroll\VocationalTrainings\{VocationalTraining, VocationalTrainings};
use InvalidArgumentException;

class VocationalTrainingsEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'vocational-trainings';

    /**
     * @deprecated Die DATEV-Spezifikation kennt diesen Pfad nicht; der Einzelabruf geht nur je Mitarbeiter: getForEmployee().
     */
    public function get(?ID $id = null): ?VocationalTraining {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VocationalTraining::fromJson($response, self::$logger);
        }, "Fetching VocationalTraining (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?VocationalTrainings {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VocationalTrainings::fromJson($response, self::$logger);
        }, "Searching VocationalTrainings");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function searchForEmployee(ID $employeeId, array $queryParams = []): ?VocationalTrainings {
        return $this->logDebugWithTimer(function () use ($employeeId, $queryParams) {
            $response = parent::getContents($queryParams, [], $this->employeeUrl($employeeId));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VocationalTrainings::fromJson($response, self::$logger);
        }, "Searching VocationalTrainings for Employee (ID: {$employeeId->toString()})");
    }

    public function getForEmployee(ID $employeeId, ID $id): ?VocationalTraining {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            $response = parent::getContents([], [], $this->employeeUrl($employeeId, $id));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return VocationalTraining::fromJson($response, self::$logger);
        }, "Fetching VocationalTraining (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function createForEmployee(ID $employeeId, VocationalTraining $vocationalTraining): ?CreatedID {
        return $this->logDebugWithTimer(fn () => $this->createObject($this->employeeUrl($employeeId), $vocationalTraining), "Creating VocationalTraining for Employee (ID: {$employeeId->toString()})");
    }

    public function updateForEmployee(ID $employeeId, ID $id, VocationalTraining $vocationalTraining): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id, $vocationalTraining) {
            return parent::putContents(self::payload($vocationalTraining), [], $this->employeeUrl($employeeId, $id), 204) === 'success';
        }, "Updating VocationalTraining (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }

    public function deleteForEmployee(ID $employeeId, ID $id): bool {
        return $this->logDebugWithTimer(function () use ($employeeId, $id) {
            return parent::deleteContents([], $this->employeeUrl($employeeId, $id)) === 'success';
        }, "Deleting VocationalTraining (ID: {$id->toString()}) for Employee (ID: {$employeeId->toString()})");
    }
}
