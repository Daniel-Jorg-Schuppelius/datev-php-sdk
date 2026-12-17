<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : UploadEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Online\SmartTransfer;

use Datev\Entities\Online\SmartTransfer\Uploads\{DynamicDataOptions, DynamicDataResult};
use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;

/**
 * Upload dynamischer Daten (/Upload/DynamicData), z. B. Empfänger- oder Absenderlisten
 * als CSV.
 */
abstract class UploadEndpointAbstract extends SmartTransferEndpointAbstract {
    protected string $endpoint = 'Upload';

    /**
     * @param string $tableName Zieltabelle (transformation.tableName, Pflicht)
     * @param array<int, array{contents: string|StreamInterface, filename: string}> $files 1 bis 10 Dateien
     */
    public function uploadDynamicData(string $tableName, array $files, ?DynamicDataOptions $options = null): ?DynamicDataResult {
        if ($tableName === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'transformation.tableName is required');
        }

        return $this->logDebugWithTimer(function () use ($tableName, $files, $options) {
            $multipart = self::fileParts('files', $files);
            $multipart[] = ['name' => 'transformation.tableName', 'contents' => $tableName];
            $body = $this->apiUpload("{$this->getEndpointUrl()}/DynamicData", array_merge($multipart, $options?->toMultipart() ?? []));

            return $body === null ? null : DynamicDataResult::fromJson($body, self::$logger);
        }, "Uploading SmartTransfer dynamic data ({$tableName}, " . count($files) . ' files)');
    }
}
