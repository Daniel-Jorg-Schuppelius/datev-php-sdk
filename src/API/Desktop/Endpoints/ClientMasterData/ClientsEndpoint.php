<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use APIToolkit\Exceptions\ApiException;
use Datev\Contracts\Abstracts\API\Desktop\ClientMasterData\MasterDataEndpointAbstract;
use Datev\Entities\ClientMasterData\Clients\{Client, Clients};
use Datev\Entities\Common\Clients\ClientID;
use InvalidArgumentException;

class ClientsEndpoint extends MasterDataEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpoint = 'clients';

    /**
     * Unbekannte ID: null wie früher, als get() die Liste durchsuchte.
     */
    public function get(?ID $id = null): ?Client {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            try {
                $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");
            } catch (ApiException $exception) {
                if ($exception->getCode() === 404) {
                    return null;
                }
                throw $exception;
            }

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Client::fromJson($response, self::$logger);
        }, "Fetching Client (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Clients {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Clients::fromJson($response, self::$logger);
        }, 'Searching Clients');
    }

    /**
     * Mit $maxNumber vergibt DATEV die nächste freie Mandantennummer bis zu diesem Wert.
     */
    public function create(Client $client, ?int $maxNumber = null): ?ClientID {
        return $this->logDebugWithTimer(function () use ($client, $maxNumber) {
            $id = $this->createObject($this->getEndpointUrl(), $client, ['max-number' => $maxNumber]);

            return $id === null ? null : new ClientID($id);
        }, 'Creating Client');
    }

    public function update(ID $id, Client $client): bool {
        return $this->logDebugWithTimer(
            fn () => $this->updateObject("{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", $id, $client),
            "Updating Client (ID: {$id->toString()})"
        );
    }
}
