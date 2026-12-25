<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AssetsStocktakingsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Entities\Accounting\Stocktakings\{StocktakingRecord, StocktakingRecords};
use InvalidArgumentException;

class AssetsStocktakingsEndpoint extends AccountingEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

    protected ID $clientId;
    protected ID $fiscalYearId;

    public function get(?ID $id = null): ?StocktakingRecord {
        if (is_null($id)) {
            return null;
        }
        return $this->getByAssetId($id->toString());
    }

    public function setClientId(ID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setFiscalYearId(ID $fiscalYearId): void {
        $this->fiscalYearId = $fiscalYearId;
    }

    protected function getBaseUrl(): string {
        return "{$this->getFiscalYearUrl()}/assets/stocktakings";
    }

    private function getFiscalYearUrl(): string {
        if (!isset($this->clientId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        if (!isset($this->fiscalYearId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Fiscal Year ID is required');
        }

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}";
    }

    /**
     * Erster Inventursatz der Anlage; alle liefert searchByAssetId().
     */
    public function getByAssetId(?string $assetId = null): ?StocktakingRecord {
        if (is_null($assetId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Asset ID is required');
        }

        return $this->searchByAssetId(new ID($assetId))?->getFirstValue();
    }

    /**
     * Alle Inventursätze einer Anlage. Der Pfad endet laut Spec mit einem Schrägstrich.
     */
    public function searchByAssetId(ID $assetId): ?StocktakingRecords {
        return $this->logDebugWithTimer(function () use ($assetId) {
            $response = parent::getContents([], [], "{$this->getFiscalYearUrl()}/assets/{$this->pathSegment($assetId->toString())}/stocktaking/");

            if (empty($response) || $response === '[]') {
                return null;
            }

            // Die Spec nennt eine Liste, der Bestand las ein Einzelobjekt: beide Formen annehmen.
            return StocktakingRecords::fromJson(str_starts_with(ltrim($response), '[') ? $response : "[{$response}]", self::$logger);
        }, "Fetching StocktakingRecords (Asset ID: {$assetId->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?StocktakingRecords {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, $this->getBaseUrl());

            if (empty($response) || $response === '[]') {
                return null;
            }

            return StocktakingRecords::fromJson($response, self::$logger);
        }, 'Searching StocktakingRecords');
    }

    /**
     * Inventurdaten einer Anlage. Der Pfad endet laut Spec mit einem Schrägstrich.
     */
    public function update(ID $assetId, StocktakingRecord $record): bool {
        return $this->logDebugWithTimer(fn () => $this->updateObject("{$this->getFiscalYearUrl()}/assets/{$this->pathSegment($assetId->toString())}/stocktaking/", $record), "Updating StocktakingRecord (Asset ID: {$assetId->toString()})");
    }
}
