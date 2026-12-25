<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ImportLogsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\AccountingFileImport;

use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Online\ClientScopedEndpointAbstract;
use Datev\Entities\Online\AccountingFileImport\ImportLogs\ImportLogs;
use InvalidArgumentException;

/**
 * accounting:file-import v2: Importprotokolle mit dem Verarbeitungsstand
 * der eingelieferten Dateien.
 *
 * Query-Parameter für search(): skip, top.
 */
class ImportLogsEndpoint extends ClientScopedEndpointAbstract {
    protected string $endpointSuffix = 'files/import-logs';

    /**
     * Auch der Einzelabruf liefert laut Spezifikation eine Liste.
     */
    public function get(ID|string|null $logId = null): ?ImportLogs {
        $id = $logId === null ? '' : self::idToString($logId);
        if ($id === '') {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Log-ID is required');
        }

        return $this->logDebugWithTimer(
            fn () => $this->fetch("{$this->getEndpointUrl()}/" . self::pathSegment($id)),
            "Fetching ImportLog (ID: {$id})"
        );
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = []): ?ImportLogs {
        return $this->logDebugWithTimer(
            fn () => $this->fetch(self::withQuery($this->getEndpointUrl(), $queryParams)),
            'Searching ImportLogs'
        );
    }

    private function fetch(string $urlPath): ?ImportLogs {
        $response = parent::getContents([], [], $urlPath);

        if (empty($response) || $response === '[]') {
            return null;
        }

        return ImportLogs::fromJson($response, self::$logger);
    }
}
