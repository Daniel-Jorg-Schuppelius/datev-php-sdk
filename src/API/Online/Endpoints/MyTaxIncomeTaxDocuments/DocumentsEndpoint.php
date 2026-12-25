<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MyTaxIncomeTaxDocuments;

use Datev\Contracts\Abstracts\API\Online\ClientScopedEndpointAbstract;
use Datev\Entities\Online\MyTaxIncomeTaxDocuments\Documents\{IncomeTaxMetadata, IncomeTaxMetadataUpload};
use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;

/**
 * my-tax:income-tax-documents v1: Einkommensteuer-Belege in einen Ordner hochladen.
 */
class DocumentsEndpoint extends ClientScopedEndpointAbstract {
    protected string $endpointSuffix = 'tax-years';

    /**
     * @param string|StreamInterface $file Dateiinhalt (Teil "file")
     */
    public function upload(int|string $taxYear, string $folderId, string|StreamInterface $file, string $filename, IncomeTaxMetadataUpload $metadata): ?IncomeTaxMetadata {
        if ($folderId === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Folder-ID is required');
        }

        return $this->logDebugWithTimer(function () use ($taxYear, $folderId, $file, $filename, $metadata) {
            $urlPath = "{$this->getEndpointUrl()}/" . self::pathSegment($taxYear) . '/folders/' . self::pathSegment($folderId) . '/documents';
            $response = $this->postMultipartRequest([
                ['name' => 'file', 'contents' => $file, 'filename' => $filename],
                ['name' => 'document', 'contents' => json_encode(self::payload($metadata), JSON_THROW_ON_ERROR), 'headers' => ['Content-Type' => 'application/json']],
            ], $urlPath, 200, [], ['retry_non_idempotent' => false]);

            $body = (string) $response->getBody();
            if ($body === '' || $body === '[]') {
                return null;
            }

            return IncomeTaxMetadata::fromJson($body, self::$logger);
        }, "Uploading MyTax document '{$filename}'");
    }
}
