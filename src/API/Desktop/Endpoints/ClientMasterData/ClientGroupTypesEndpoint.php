<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientGroupTypesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\ClientMasterData\MasterDataEndpointAbstract;
use Datev\Entities\ClientMasterData\ClientGroupTypes\{ClientGroupType, ClientGroupTypeID, ClientGroupTypes};
use InvalidArgumentException;

class ClientGroupTypesEndpoint extends MasterDataEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpoint = 'client-group-types';

    public function get(?ID $id = null): ?ClientGroupType {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $id = null): ?ClientGroupType {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientGroupType::fromJson($response, self::$logger);
        }, "Fetching ClientGroupType (ID: {$id})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?ClientGroupTypes {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientGroupTypes::fromJson($response, self::$logger);
        }, 'Searching ClientGroupTypes');
    }

    public function create(ClientGroupType $clientGroupType): ?ClientGroupTypeID {
        return $this->logDebugWithTimer(function () use ($clientGroupType) {
            $id = $this->createObject($this->getEndpointUrl(), $clientGroupType);

            return $id === null ? null : new ClientGroupTypeID($id);
        }, 'Creating ClientGroupType');
    }

    public function update(ID $id, ClientGroupType $clientGroupType): bool {
        return $this->logDebugWithTimer(
            fn () => $this->updateObject("{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", $id, $clientGroupType),
            "Updating ClientGroupType (ID: {$id->toString()})"
        );
    }
}
