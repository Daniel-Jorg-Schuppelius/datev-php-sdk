<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : GroupsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\IdentityAndAccessManagement;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\IdentityAndAccessManagement\Groups\{Group, Groups};
use InvalidArgumentException;

class GroupsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'iam/v1';
    protected string $endpoint = 'Groups';

    public function get(?ID $id = null): ?Group {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Group::fromJson($response, self::$logger);
        }, "Fetching Group (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Groups {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Groups::fromJson($response, self::$logger);
        }, 'Searching Groups');
    }

    /**
     * Laut Spec antwortet DATEV mit 204 und nennt die neue ID im Link-Header; kommt doch
     * ein Body, wird er gelesen.
     */
    public function create(Group $group): ?Group {
        return $this->logDebugWithTimer(function () use ($group) {
            $payload = self::payload($group);
            unset($payload['id']);
            ['body' => $body, 'id' => $id] = $this->createResource($this->getEndpointUrl(), $payload, [200, 201, 204]);

            if ($body !== '' && $body !== 'success' && $body !== '[]') {
                return Group::fromJson($body, self::$logger);
            }

            return $id === null ? null : Group::fromArray(['id' => $id], self::$logger);
        }, 'Creating Group');
    }

    /**
     * Die Spec verlangt die ID auch im Body; sie folgt dem Pfad.
     */
    public function update(ID $id, Group $group): bool {
        return $this->logDebugWithTimer(function () use ($id, $group) {
            parent::putContents(['id' => $id->toString()] + self::payload($group), [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", [200, 204]);

            return true;
        }, "Updating Group (ID: {$id->toString()})");
    }

    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(
            fn () => parent::deleteContents([], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}") === 'success',
            "Deleting Group (ID: {$id->toString()})"
        );
    }
}
