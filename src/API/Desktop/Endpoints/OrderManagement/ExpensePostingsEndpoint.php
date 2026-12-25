<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ExpensePostingsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\OrderManagement;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\OrderManagement\ExpensePostings\{ExpensePosting, ExpensePostings};

class ExpensePostingsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'order-management/v1';
    protected string $endpoint = 'orders';

    /**
     * @deprecated Die DATEV-Spezifikation Order Management 1.4.9 kennt keinen Einzelabruf; search() verwenden.
     */
    public function get(?ID $id = null): ?ExpensePosting {
        if (is_null($id)) {
            return null;
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/expensepostings/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ExpensePosting::fromJson($response, self::$logger);
        }, "Fetching ExpensePosting (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function getForOrder(int $orderId, array $queryParams = []): ?ExpensePostings {
        return $this->logDebugWithTimer(function () use ($orderId, $queryParams) {
            $response = parent::getContents($queryParams, [], "{$this->getEndpointUrl()}/{$this->pathSegment($orderId)}/expensepostings");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ExpensePostings::fromJson($response, self::$logger);
        }, "Fetching ExpensePostings for Order (ID: {$orderId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?ExpensePostings {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/expensepostings");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ExpensePostings::fromJson($response, self::$logger);
        }, 'Searching ExpensePostings');
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function create(int $orderId, int $suborderId, ExpensePosting $expensePosting, array $queryParams = []): bool {
        return $this->logDebugWithTimer(function () use ($orderId, $suborderId, $expensePosting, $queryParams) {
            // automaticintegration und deletemassdataonfailure sind Query-Parameter; nie wiederholen, sonst doppelte Auslagen.
            $urlPath = self::withQuery("{$this->getEndpointUrl()}/{$this->pathSegment($orderId)}/suborders/{$this->pathSegment($suborderId)}/expensepostings", $queryParams);
            parent::postContents(self::payload($expensePosting), ['retry_non_idempotent' => false], $urlPath);

            // Laut Spec 201 ohne Body; einen anderen Status meldet postContents() als Ausnahme.
            return true;
        }, "Creating ExpensePosting for Order (ID: {$orderId}, Suborder: {$suborderId})");
    }
}
