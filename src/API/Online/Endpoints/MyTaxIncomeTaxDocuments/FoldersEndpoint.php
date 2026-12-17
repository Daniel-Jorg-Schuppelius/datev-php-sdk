<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : FoldersEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MyTaxIncomeTaxDocuments;

use Datev\Contracts\Abstracts\API\Online\ClientScopedEndpointAbstract;
use Datev\Entities\Online\MyTaxIncomeTaxDocuments\Folders\Folder;
use InvalidArgumentException;

/**
 * my-tax:income-tax-documents v1: Belegordner eines Steuerjahres
 * (zwölf Standardordner mit höchstens einer Ebene Unterordner).
 */
class FoldersEndpoint extends ClientScopedEndpointAbstract {
    protected string $endpointSuffix = 'tax-years';

    /**
     * Wurzelordner des Steuerjahres; die Standardordner stehen in sub_folders.
     *
     * @param string $language Pflicht-Header Accept-Language, bestimmt die Ordnernamen
     */
    public function getFolders(int|string $taxYear, string $language = 'de'): ?Folder {
        if ((string) $taxYear === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Tax year is required');
        }

        return $this->logDebugWithTimer(function () use ($taxYear, $language) {
            $urlPath = "{$this->getEndpointUrl()}/" . rawurlencode((string) $taxYear) . '/folders';
            $response = parent::getContents([], ['headers' => ['Accept-Language' => $language]], $urlPath);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Folder::fromJson($response, self::$logger);
        }, "Fetching MyTax folders ({$taxYear})");
    }
}
