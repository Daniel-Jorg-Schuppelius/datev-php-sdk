<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmployeesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\ClientMasterData\MasterDataEndpointAbstract;
use Datev\Entities\ClientMasterData\Employees\{Employee, Employees};
use Datev\Entities\Common\Employees\EmployeeID;
use InvalidArgumentException;

class EmployeesEndpoint extends MasterDataEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpoint = 'employees';

    public function get(?ID $id = null): ?Employee {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $id = null): ?Employee {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Employee::fromJson($response, self::$logger);
        }, "Fetching Employee (ID: {$id})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Employees {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Employees::fromJson($response, self::$logger);
        }, 'Searching Employees');
    }

    public function create(Employee $employee): ?EmployeeID {
        return $this->logDebugWithTimer(function () use ($employee) {
            $id = $this->createObject($this->getEndpointUrl(), $employee);

            return $id === null ? null : new EmployeeID($id);
        }, 'Creating Employee');
    }

    public function update(ID $id, Employee $employee): bool {
        return $this->logDebugWithTimer(
            fn () => $this->updateObject("{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", $id, $employee),
            "Updating Employee (ID: {$id->toString()})"
        );
    }
}
