<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientCategoryTypesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\ClientMasterData\MasterDataEndpointAbstract;
use Datev\Entities\ClientMasterData\ClientCategoryTypes\{ClientCategoryType, ClientCategoryTypeID, ClientCategoryTypes};
use InvalidArgumentException;

class ClientCategoryTypesEndpoint extends MasterDataEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpoint = 'client-category-types';

    public function get(?ID $id = null): ?ClientCategoryType {
        if (is_null($id)) {
            return null;
        }
        return $this->getById($id->toString());
    }

    public function getById(?string $id = null): ?ClientCategoryType {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id)}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientCategoryType::fromJson($response, self::$logger);
        }, "Fetching ClientCategoryType (ID: {$id})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?ClientCategoryTypes {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return ClientCategoryTypes::fromJson($response, self::$logger);
        }, 'Searching ClientCategoryTypes');
    }

    public function create(ClientCategoryType $clientCategoryType): ?ClientCategoryTypeID {
        return $this->logDebugWithTimer(function () use ($clientCategoryType) {
            $id = $this->createObject($this->getEndpointUrl(), $clientCategoryType);

            return $id === null ? null : new ClientCategoryTypeID($id);
        }, 'Creating ClientCategoryType');
    }

    public function update(ID $id, ClientCategoryType $clientCategoryType): bool {
        return $this->logDebugWithTimer(
            fn () => $this->updateObject("{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", $id, $clientCategoryType),
            "Updating ClientCategoryType (ID: {$id->toString()})"
        );
    }
}
