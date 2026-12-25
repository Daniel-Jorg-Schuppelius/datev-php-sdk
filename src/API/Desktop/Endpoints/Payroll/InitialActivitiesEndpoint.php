<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : InitialActivitiesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Common\Employees\EmployeeID;
use Datev\Entities\Payroll\InitialActivities\InitialActivities;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;

class InitialActivitiesEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'initial-activities';

    protected EmployeeID $employeeID;

    public function __construct(ApiClientInterface $client, ?LoggerInterface $logger = null, ?ClientID $clientID = null, ?EmployeeID $employeeID = null) {
        parent::__construct($client, $logger, $clientID);
        if ($employeeID !== null) {
            $this->employeeID = $employeeID;
        }
    }

    public function getEmployeeID(): EmployeeID {
        if (!isset($this->employeeID)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->employeeID;
    }

    public function setEmployeeID(EmployeeID $employeeID): void {
        $this->employeeID = $employeeID;
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?InitialActivities {
        if (!$this->getEmployeeID()->isValid()) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Employee ID is required');
        }

        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/employees/{$this->pathSegment($this->employeeID->toString())}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return InitialActivities::fromJson($response, self::$logger);
        }, "Searching InitialActivities for Employee (ID: {$this->employeeID->toString()})");
    }
}
