<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ImportEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\AccountingFileImport;

use Datev\API\Online\Support\JobLocation;
use Datev\Contracts\Abstracts\API\Online\ClientScopedEndpointAbstract;
use Datev\Entities\Online\AccountingFileImport\Imports\ImportSource;
use Psr\Http\Message\StreamInterface;

/**
 * accounting:file-import v2: Rechnungen im UN/CEFACT-Format einliefern.
 *
 * Die API antwortet mit 303 und verweist im Location-Header auf das
 * Importprotokoll; abgefragt wird es über ImportLogsEndpoint::get().
 */
class ImportEndpoint extends ClientScopedEndpointAbstract {
    protected string $endpointSuffix = 'files/import';

    /**
     * @param string|StreamInterface $file Rechnung als XML (Teil "file")
     * @param string $filename Eindeutiger Name, am besten eine UUID; gleiche Namen behandelt die API als eine Datei
     * @return JobLocation|null Verweis auf das Importprotokoll; getJobId() ist die log-id
     */
    public function upload(
        string|StreamInterface $file,
        string $filename,
        ImportSource $source,
        ?string $requestId = null,
        ?string $applicationName = null,
        ?string $applicationVersion = null,
        ?string $applicationVendor = null
    ): ?JobLocation {
        return $this->logDebugWithTimer(function () use ($file, $filename, $source, $requestId, $applicationName, $applicationVersion, $applicationVendor) {
            $multipart = [['name' => 'file', 'contents' => $file, 'filename' => $filename, 'headers' => ['Content-Type' => 'application/xml']]];
            foreach (self::payload($source) as $name => $value) {
                $multipart[] = ['name' => $name, 'contents' => (string) $value];
            }

            $headers = array_filter([
                'Request-Id' => $requestId,
                'Client-Application-Name' => $applicationName,
                'Client-Application-Version' => $applicationVersion,
                'Client-Application-Vendor' => $applicationVendor,
            ], static fn (?string $value): bool => $value !== null);

            // Kein Folgen des 303: das Protokoll wäre beim Upload noch nicht fertig.
            $response = $this->postMultipartRequest($multipart, null, 303, $headers, ['retry_non_idempotent' => false, 'allow_redirects' => false]);

            return JobLocation::fromResponse($response);
        }, "Importing file '{$filename}'");
    }
}
