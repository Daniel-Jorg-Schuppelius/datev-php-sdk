<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientGroupsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\ClientMasterData\ClientGroups\{ClientGroup, ClientGroups};

class ClientGroupsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'master-data/v1';
    protected string $endpoint = 'client-groups';

    protected ?ID $clientId = null;

    public function get(?ID $id = null): ?ClientGroup {
        return null;
    }

    public function setClientId(?ID $clientId): void {
        $this->clientId = $clientId;
    }

    protected function getBaseUrl(): string {
        if (isset($this->clientId)) {
            return "{$this->getServiceUrl()}/clients/{$this->pathSegment($this->clientId->toString())}/client-groups";
        }
        return $this->getEndpointUrl();
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?ClientGroups {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientGroups::fromJson($response, self::$logger);
        }, 'Searching ClientGroups');
    }

    /**
     * Die Liste ersetzt die Gruppenzuordnung des Mandanten; neue Zuordnungen brauchen eine eigene GUID als id.
     */
    public function updateForClient(ID $clientId, ClientGroups $clientGroups): bool {
        return $this->logDebugWithTimer(
            fn () => parent::putContents(self::payload($clientGroups), [], "{$this->getServiceUrl()}/clients/{$this->pathSegment($clientId->toString())}/client-groups", 204) === 'success',
            "Updating ClientGroups (Client: {$clientId->toString()})"
        );
    }
}
