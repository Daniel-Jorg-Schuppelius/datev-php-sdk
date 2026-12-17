<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : UploadEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\SmartTransferOutbound;

use Datev\Contracts\Abstracts\API\Online\SmartTransfer\UploadEndpointAbstract;
use Psr\Http\Message\StreamInterface;

/**
 * smarttransfer:outbound: Upload dynamischer Daten und Import von Geschäftspartnern.
 */
class UploadEndpoint extends UploadEndpointAbstract {
    /**
     * Importiert Geschäftspartner aus einer Datei; die API antwortet ohne Inhalt.
     */
    public function uploadBusinessPartners(string|StreamInterface $file, string $filename): bool {
        return $this->logDebugWithTimer(function () use ($file, $filename) {
            $this->apiUpload("{$this->getEndpointUrl()}/BusinessPartnersImport", [['name' => 'file', 'contents' => $file, 'filename' => $filename]], [200, 202, 204]);

            return true;
        }, "Uploading SmartTransfer business partners '{$filename}'");
    }
}
