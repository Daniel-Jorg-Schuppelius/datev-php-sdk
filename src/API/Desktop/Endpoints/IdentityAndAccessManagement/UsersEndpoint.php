<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : UsersEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\IdentityAndAccessManagement;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\IdentityAndAccessManagement\Users\{User, Users};
use InvalidArgumentException;

class UsersEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'iam/v1';
    protected string $endpoint = 'Users';

    public function get(?ID $id = null): ?User {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return User::fromJson($response, self::$logger);
        }, "Fetching User (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Users {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Users::fromJson($response, self::$logger);
        }, 'Searching Users');
    }

    public function me(): ?User {
        return $this->logDebugWithTimer(function () {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/me");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return User::fromJson($response, self::$logger);
        }, 'Fetching current User (me)');
    }

    /**
     * Laut Spec antwortet DATEV mit 204 und nennt die neue ID im Link-Header; kommt doch
     * ein Body, wird er gelesen.
     */
    public function create(User $user): ?User {
        return $this->logDebugWithTimer(function () use ($user) {
            $payload = self::payload($user);
            unset($payload['id']);
            ['body' => $body, 'id' => $id] = $this->createResource($this->getEndpointUrl(), $payload, [200, 201, 204]);

            if ($body !== '' && $body !== 'success' && $body !== '[]') {
                return User::fromJson($body, self::$logger);
            }

            return $id === null ? null : User::fromArray(['id' => $id], self::$logger);
        }, 'Creating User');
    }

    /**
     * Die Spec verlangt die ID auch im Body; sie folgt dem Pfad.
     */
    public function update(ID $id, User $user): bool {
        return $this->logDebugWithTimer(function () use ($id, $user) {
            parent::putContents(['id' => $id->toString()] + self::payload($user), [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", [200, 204]);

            return true;
        }, "Updating User (ID: {$id->toString()})");
    }

    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(
            fn () => parent::deleteContents([], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}") === 'success',
            "Deleting User (ID: {$id->toString()})"
        );
    }
}
