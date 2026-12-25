<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientCategoriesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\ClientMasterData\ClientCategories\{ClientCategories, ClientCategory};
use Datev\Entities\Common\Clients\ClientID;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;

class ClientCategoriesEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'master-data/v1';
    protected string $endpoint = 'clients/{client-id}';
    protected string $endpointSuffix = 'client-categories';

    protected ClientID $clientID;

    /**
     * Nur searchByClient() und get() brauchen den Mandanten; search() liest alle Zuordnungen.
     */
    public function __construct(ApiClientInterface $client, ?LoggerInterface $logger = null, ?ClientID $clientID = null) {
        parent::__construct($client, $logger);
        if ($clientID !== null) {
            $this->clientID = $clientID;
        }
    }

    /**
     * @deprecated Die DATEV-Spezifikation Client Master Data 1.7.1 kennt keinen Einzelabruf; searchByClient() verwenden.
     */
    public function get(?ID $id = null): ?ClientCategory {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientCategory::fromJson($response, self::$logger);
        }, "Fetching ClientCategory (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function searchByClient(array $queryParams = [], array $options = []): ?ClientCategories {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientCategories::fromJson($response, self::$logger);
        }, 'Searching ClientCategories by Client');
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?ClientCategories {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getServiceUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientCategories::fromJson($response, self::$logger);
        }, 'Searching ClientCategories');
    }

    public function getClientID(): ClientID {
        if (!isset($this->clientID)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        return $this->clientID;
    }

    public function setClientID(ClientID $clientID): void {
        $this->clientID = $clientID;
    }

    protected function getEndpointUrl(): string {
        return str_replace('{client-id}', self::pathSegment($this->getClientID()->toString()), parent::getEndpointUrl());
    }

    /**
     * Die Liste ersetzt alle Kategoriezuordnungen des Mandanten; vorher abrufen, sonst gehen fehlende verloren.
     */
    public function updateForClient(ID $clientId, ClientCategories $clientCategories): bool {
        return $this->logDebugWithTimer(
            fn () => parent::putContents(self::payload($clientCategories), [], "{$this->getServiceUrl()}/clients/{$this->pathSegment($clientId->toString())}/client-categories", 204) === 'success',
            "Updating ClientCategories (Client: {$clientId->toString()})"
        );
    }
}
