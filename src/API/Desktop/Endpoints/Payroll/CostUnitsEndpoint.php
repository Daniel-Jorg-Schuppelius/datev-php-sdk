<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostUnitsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Payroll;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Payroll\PayrollEndpointAbstract;
use Datev\Entities\Payroll\CostUnits\{CostUnit, CostUnits};
use InvalidArgumentException;

class CostUnitsEndpoint extends PayrollEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointSuffix = 'cost-units';

    public function get(?ID $id = null): ?CostUnit {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostUnit::fromJson($response, self::$logger);
        }, "Fetching CostUnit (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?CostUnits {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CostUnits::fromJson($response, self::$logger);
        }, "Searching CostUnits");
    }

    public function update(ID $id, CostUnit $costUnit): bool {
        return $this->logDebugWithTimer(function () use ($id, $costUnit) {
            return parent::putContents(self::payload($costUnit), [], $this->resourceUrl($id), 204) === 'success';
        }, "Updating CostUnit (ID: {$id->toString()})");
    }

    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(function () use ($id) {
            return parent::deleteContents([], $this->resourceUrl($id)) === 'success';
        }, "Deleting CostUnit (ID: {$id->toString()})");
    }
}
