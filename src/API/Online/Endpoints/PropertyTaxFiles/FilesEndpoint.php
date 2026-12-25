<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : FilesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\PropertyTaxFiles;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\EndpointAbstract;
use Datev\Entities\Online\PropertyTaxFiles\Files\{FileMetadata, UploadOrder};
use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;

/**
 * property-tax:files v2: Dateien zur Grundsteuererklärung eines Mandanten
 * (Stammdaten-ID aus master-data:master-clients) hochladen. Die Sandbox liegt
 * hier unter /datev-sandbox.
 */
class FilesEndpoint extends EndpointAbstract {
    protected string $endpoint = 'master-clients';

    /**
     * Nimmt die Datei an (202); order_id wird zur Dokument-ID im DMS.
     *
     * @param string|StreamInterface $file Dateiinhalt (Teil "file")
     */
    public function upload(ID|string $masterClientId, string|StreamInterface $file, string $filename, FileMetadata $metadata): ?UploadOrder {
        $id = self::idToString($masterClientId);
        if ($id === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Master-Client-ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id, $file, $filename, $metadata) {
            $urlPath = "{$this->getEndpointUrl()}/" . self::pathSegment($id) . '/files';
            $response = $this->postMultipartRequest([
                ['name' => 'file', 'contents' => $file, 'filename' => $filename],
                ['name' => 'metadata', 'contents' => json_encode(self::payload($metadata), JSON_THROW_ON_ERROR), 'headers' => ['Content-Type' => 'application/json']],
            ], $urlPath, 202, [], ['retry_non_idempotent' => false]);

            $body = (string) $response->getBody();
            if ($body === '' || $body === '[]') {
                return null;
            }

            return UploadOrder::fromJson($body, self::$logger);
        }, "Uploading property tax file '{$filename}'");
    }
}
