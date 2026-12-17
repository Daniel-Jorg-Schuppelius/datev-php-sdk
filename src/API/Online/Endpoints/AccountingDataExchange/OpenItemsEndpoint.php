<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OpenItemsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\AccountingDataExchange;

use Datev\Contracts\Abstracts\API\Online\FiscalYearScopedEndpointAbstract;
use Datev\Entities\Online\AccountingDataExchange\Jobs\Job;
use Datev\Enums\Online\DataExchangeClearedType;

/**
 * Accounting Data Exchange v1: startet den asynchronen Export der offenen
 * Posten eines Wirtschaftsjahres (202 + Job-ID).
 * Ergebnis-Abruf über OpenItemsJobsEndpoint, Status über JobsEndpoint.
 */
class OpenItemsEndpoint extends FiscalYearScopedEndpointAbstract {
    protected string $endpointSuffix = 'open-items';

    /**
     * @param bool $includeDocumentLink Belegverknüpfungen in das Ergebnis aufnehmen
     */
    public function createJob(DataExchangeClearedType $clearedType = DataExchangeClearedType::OpenItem, bool $includeDocumentLink = false): ?Job {
        return $this->logDebugWithTimer(function () use ($clearedType, $includeDocumentLink) {
            $urlPath = self::withQuery($this->getEndpointUrl(), [
                'isClearedType' => $clearedType->value,
                'includeDocumentLink' => $includeDocumentLink ? true : null,
            ]);

            $response = (string) $this->requestResponse('POST', $urlPath, ['retry_non_idempotent' => false], 202)->getBody();

            if ($response === '' || $response === '[]') {
                return null;
            }

            return Job::fromJson($response, self::$logger);
        }, 'Creating OpenItems export job');
    }
}
