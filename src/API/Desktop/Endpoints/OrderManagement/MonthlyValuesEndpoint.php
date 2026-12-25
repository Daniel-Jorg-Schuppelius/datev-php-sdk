<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MonthlyValuesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\OrderManagement;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\OrderManagement\MonthlyValues\{MonthlyValue, MonthlyValues};

class MonthlyValuesEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'order-management/v1';
    protected string $endpoint = 'orders/monthlyvalues';

    /**
     * @deprecated Die DATEV-Spezifikation Order Management 1.4.9 kennt keinen Einzelabruf; search() verwenden.
     */
    public function get(?ID $id = null): ?MonthlyValue {
        if (is_null($id)) {
            return null;
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyValue::fromJson($response, self::$logger);
        }, "Fetching MonthlyValue (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?MonthlyValues {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyValues::fromJson($response, self::$logger);
        }, 'Searching MonthlyValues');
    }

    /**
     * Monatswerte eines Auftrags (GET /orders/{orderid}/monthlyvalues): costrate (1–9) und select.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getForOrder(int $orderId, array $queryParams = []): ?MonthlyValues {
        return $this->logDebugWithTimer(function () use ($orderId, $queryParams) {
            $response = parent::getContents($queryParams, [], "{$this->getServiceUrl()}/orders/{$this->pathSegment($orderId)}/monthlyvalues");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return MonthlyValues::fromJson($response, self::$logger);
        }, "Fetching MonthlyValues for Order (ID: {$orderId})");
    }
}
