<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentStatesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\API\Desktop\Endpoints\DocumentManagement;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\DocumentManagement\Documents\States\{DocumentState, DocumentStates};
use InvalidArgumentException;

class DocumentStatesEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'dms/v2';
    protected string $endpoint = 'documentstates';

    public function get(?ID $id = null): ?DocumentState {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return DocumentState::fromJson($response, self::$logger);
        }, "Fetching DocumentState (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?DocumentStates {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return DocumentStates::fromJson($response, self::$logger);
        }, 'Searching DocumentStates');
    }

    /**
     * Nie wiederholt: ein zweiter Versuch legte den Status doppelt an.
     */
    public function create(DocumentState $state): ?DocumentState {
        return $this->logDebugWithTimer(function () use ($state) {
            $payload = self::payload($state);
            unset($payload['id']);
            $response = parent::postContents($payload, ['retry_non_idempotent' => false], $this->getEndpointUrl(), 200);

            if ($response === '' || $response === '[]') {
                return null;
            }

            return DocumentState::fromJson($response, self::$logger);
        }, 'Creating DocumentState');
    }
}
