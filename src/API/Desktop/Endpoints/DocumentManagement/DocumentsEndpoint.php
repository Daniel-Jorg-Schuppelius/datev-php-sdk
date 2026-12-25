<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\API\Desktop\Endpoints\DocumentManagement;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use CommonToolkit\Helper\Data\NumberHelper;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\DocumentManagement\DispatcherInformations\DispatcherInformation;
use Datev\Entities\DocumentManagement\Documents\{Document, Documents};
use Datev\Entities\DocumentManagement\Documents\Updates\DocumentUpdate;
use InvalidArgumentException;

class DocumentsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'dms/v2';
    protected string $endpoint = 'documents';

    public function get(?ID $id = null): ?Document {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Document::fromJson($response, self::$logger);
        }, "Fetching Document (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Documents {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Documents::fromJson($response, self::$logger);
        }, 'Searching Documents');
    }

    /**
     * Legt ein Dokument an. Die Dateien lädt vorher DocumentFilesEndpoint::upload() hoch,
     * die structure_items nennen deren document_file_id. Nie wiederholt: ein zweiter
     * Versuch legte das Dokument doppelt an.
     */
    public function create(Document $document): ?Document {
        return $this->logDebugWithTimer(function () use ($document) {
            $payload = self::payload($document);
            if (isset($payload['amount']) && is_numeric($payload['amount'])) {
                // DocumentCreate verlangt den Betrag als Text mit Komma (^\d{1,10}(,\d{1,2})?$).
                $payload['amount'] = NumberHelper::toGermanFormat($payload['amount']);
            }

            $response = $this->client->post($this->getEndpointUrl(), [
                'body' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'retry_non_idempotent' => false,
            ]);

            $body = $this->handleResponse($response, [200, 201]);

            if ($body !== '' && $body !== '[]') {
                return Document::fromJson($body, self::$logger);
            }

            if (preg_match('#/documents/([^/?]+)$#', $response->getHeaderLine('Location'), $match) === 1) {
                return Document::fromArray(['id' => $match[1]], self::$logger);
            }

            return null;
        }, 'Creating Document');
    }

    /**
     * Die Spec verlangt die ID auch im Body; sie folgt dem Pfad.
     */
    public function update(ID $id, DocumentUpdate $document): bool {
        return $this->logDebugWithTimer(
            fn () => parent::putContents(['id' => $id->toString()] + self::payload($document), [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", 204) === 'success',
            "Updating Document (ID: {$id->toString()})"
        );
    }

    /**
     * Gelöschte Dokumente bleiben über get() lesbar; endgültig entfernt sie deletePermanently().
     */
    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(
            fn () => parent::deleteContents([], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}") === 'success',
            "Deleting Document (ID: {$id->toString()})"
        );
    }

    public function deletePermanently(ID $id): bool {
        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::deleteContents([], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}/delete-permanently");

            return $response === 'success';
        }, "Deleting Document permanently (ID: {$id->toString()})");
    }

    public function addDispatcherInformation(ID $documentId, DispatcherInformation $dispatcherInfo): bool {
        return $this->logDebugWithTimer(function () use ($documentId, $dispatcherInfo) {
            $response = parent::postContents(
                self::payload($dispatcherInfo),
                ['retry_non_idempotent' => false],
                "{$this->getEndpointUrl()}/{$this->pathSegment($documentId->toString())}/dispatcher-information",
                204
            );

            return $response === 'success';
        }, "Adding DispatcherInformation to Document (ID: {$documentId->toString()})");
    }
}
