<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : StructureItemsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\API\Desktop\Endpoints\DocumentManagement;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\DocumentManagement\Documents\DocumentID;
use Datev\Entities\DocumentManagement\StructureItems\{StructureItem, StructureItems};
use Datev\Entities\DocumentManagement\StructureItems\Updates\StructureItemUpdate;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;

class StructureItemsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'dms/v2';
    protected string $endpoint = 'documents/{id}';
    protected string $endpointSuffix = 'structure-items';

    protected DocumentID $documentID;

    /**
     * Ohne $documentID vor dem ersten Aufruf setDocumentID() verwenden.
     */
    public function __construct(ApiClientInterface $client, ?LoggerInterface $logger = null, ?DocumentID $documentID = null) {
        parent::__construct($client, $logger);
        if ($documentID !== null) {
            $this->documentID = $documentID;
        }
    }

    public function get(?ID $id = null): ?StructureItem {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return StructureItem::fromJson($response, self::$logger);
        }, "Fetching StructureItem (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?StructureItems {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->endpointSuffix}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return StructureItems::fromJson($response, self::$logger);
        }, 'Searching StructureItems');
    }

    /**
     * Hängt eine Datei (type 1) oder einen Ordner (type 2) an die Struktur des Dokuments;
     * $insertPosition ("first" oder "last") legt die Stelle im Ordner fest. Nie wiederholt:
     * ein zweiter Versuch hängte das Element doppelt an.
     */
    public function create(StructureItem $item, ?string $insertPosition = null): ?StructureItem {
        return $this->logDebugWithTimer(function () use ($item, $insertPosition) {
            $payload = self::payload($item);
            unset($payload['id']);
            $response = parent::postContents(
                $payload,
                ['retry_non_idempotent' => false],
                self::withQuery("{$this->getEndpointUrl()}/{$this->endpointSuffix}", ['insertposition' => $insertPosition]),
                200
            );

            if ($response === '' || $response === '[]') {
                return null;
            }

            return StructureItem::fromJson($response, self::$logger);
        }, 'Creating StructureItem');
    }

    /**
     * Die Spec verlangt die ID auch im Body, dort als Zahl; sie folgt dem Pfad.
     */
    public function update(ID $id, StructureItemUpdate $item): bool {
        return $this->logDebugWithTimer(
            fn () => parent::putContents(['id' => (int) $id->toString()] + self::payload($item), [], "{$this->getEndpointUrl()}/{$this->endpointSuffix}/{$this->pathSegment($id->toString())}", 204) === 'success',
            "Updating StructureItem (ID: {$id->toString()})"
        );
    }

    public function getDocumentID(): DocumentID {
        if (!isset($this->documentID)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Document ID is required');
        }

        return $this->documentID;
    }

    public function setDocumentID(DocumentID $documentID): void {
        $this->documentID = $documentID;
    }

    protected function getEndpointUrl(): string {
        return str_replace('{id}', self::pathSegment($this->getDocumentID()->toString()), parent::getEndpointUrl());
    }
}
