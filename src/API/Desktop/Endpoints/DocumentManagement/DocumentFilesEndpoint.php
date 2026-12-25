<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentFilesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\DocumentManagement;

use APIToolkit\Entities\ID;
use APIToolkit\Exceptions\ApiException;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\DocumentManagement\DocumentFiles\DocumentFile;
use InvalidArgumentException;
use JsonException;
use Psr\Http\Message\StreamInterface;

class DocumentFilesEndpoint extends EndpointAbstract {
    protected string $endpointPrefix = 'dms/v2';
    protected string $endpoint = 'document-files';

    public function get(?ID $id = null): ?DocumentFile {
        // This endpoint returns binary file content, not a DocumentFile entity
        // Use getFile() or getFileById() to retrieve file content
        return null;
    }

    public function getFile(?ID $id = null): ?string {
        if (is_null($id)) {
            return null;
        }
        return $this->getFileById($id->toString());
    }

    public function getFileById(?string $fileId = null): ?string {
        if (is_null($fileId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Document File ID is required');
        }

        return $this->logDebugWithTimer(function () use ($fileId) {
            // Der Client fragt standardmäßig JSON an; Dateien liefert DATEV nur als octet-stream (sonst 406).
            $response = parent::getContents([], ['headers' => ['Accept' => 'application/octet-stream']], "{$this->getEndpointUrl()}/{$this->pathSegment($fileId)}");

            return $response === '' ? null : $response;
        }, "Fetching DocumentFile (ID: {$fileId})");
    }

    /**
     * Dateiinhalt als Stream; große Dateien (die Spec nennt bis 200 MB) liegen damit nicht als Text im Speicher.
     */
    public function getFileStream(ID|string $fileId): StreamInterface {
        $id = $fileId instanceof ID ? $fileId->toString() : $fileId;

        return $this->logDebugWithTimer(function () use ($id) {
            $response = $this->client->get("{$this->getEndpointUrl()}/{$this->pathSegment($id)}", ['headers' => ['Accept' => 'application/octet-stream']]);

            if ($response->getStatusCode() !== 200) {
                throw new ApiException('Unexpected response status code', $response->getStatusCode(), $response);
            }

            return $response->getBody();
        }, "Fetching DocumentFile as stream (ID: {$id})");
    }

    /**
     * Legt eine Datei ab, die danach über ihre ID an ein Strukturelement gehängt wird. Nie wiederholt.
     */
    public function upload(string|StreamInterface $fileContent): ?DocumentFile {
        if ($fileContent === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'File content is required');
        }

        return $this->logDebugWithTimer(function () use ($fileContent) {
            $response = $this->client->post($this->getEndpointUrl(), [
                'body' => $fileContent,
                'headers' => [
                    'Content-Type' => 'application/octet-stream',
                ],
                'retry_non_idempotent' => false,
            ]);

            $body = $this->handleResponse($response, [200, 201]);

            if ($body === '' || $body === '[]') {
                return null;
            }

            try {
                return DocumentFile::fromJson($body, self::$logger);
            } catch (JsonException $e) {
                throw new ApiException('Upload response is not JSON', $response->getStatusCode(), $response, $e);
            }
        }, 'Uploading DocumentFile');
    }
}
