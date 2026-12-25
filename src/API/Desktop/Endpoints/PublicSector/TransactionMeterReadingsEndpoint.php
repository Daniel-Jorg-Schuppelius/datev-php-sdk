<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TransactionMeterReadingsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\PublicSector;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\{GUID, ID};
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\PublicSector\TransactionMeterReadings\{TransactionMeterReading, TransactionMeterReadings};
use InvalidArgumentException;

class TransactionMeterReadingsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'public-sector/v1';
    protected string $endpoint = 'clients';

    protected GUID $clientId;
    protected GUID $citizenId;
    protected int $feeId;
    protected string $meterId;

    public function setClientId(GUID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setCitizenId(GUID $citizenId): void {
        $this->citizenId = $citizenId;
    }

    public function setFeeId(int $feeId): void {
        $this->feeId = $feeId;
    }

    public function setMeterId(string $meterId): void {
        $this->meterId = $meterId;
    }

    public function get(?ID $id = null): ?TransactionMeterReading {
        if (is_null($id)) {
            return null;
        }
        return $this->getById((int) $id->toString());
    }

    public function getById(?int $transactionId = null): ?TransactionMeterReading {
        if (!isset($this->clientId) || !isset($this->citizenId) || !isset($this->feeId) || !isset($this->meterId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID, Citizen ID, Fee ID and Meter ID are required');
        }

        if (is_null($transactionId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Transaction ID is required');
        }

        return $this->logDebugWithTimer(function () use ($transactionId) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/citizen/{$this->pathSegment($this->citizenId->toString())}/fees/{$this->pathSegment($this->feeId)}/meters/{$this->pathSegment($this->meterId)}/transaction-meter-readings/{$this->pathSegment($transactionId)}/");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TransactionMeterReading::fromJson($response, self::$logger);
        }, "Fetching TransactionMeterReading (ID: {$transactionId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?TransactionMeterReadings {
        if (!isset($this->clientId) || !isset($this->citizenId) || !isset($this->feeId) || !isset($this->meterId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID, Citizen ID, Fee ID and Meter ID are required');
        }

        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/citizen/{$this->pathSegment($this->citizenId->toString())}/fees/{$this->pathSegment($this->feeId)}/meters/{$this->pathSegment($this->meterId)}/transaction-meter-readings/");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TransactionMeterReadings::fromJson($response, self::$logger);
        }, "Searching TransactionMeterReadings");
    }

    public function create(TransactionMeterReading $transaction): bool {
        if (!isset($this->clientId) || !isset($this->citizenId) || !isset($this->feeId) || !isset($this->meterId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID, Citizen ID, Fee ID and Meter ID are required');
        }

        return $this->logDebugWithTimer(function () use ($transaction) {
            parent::postContents(self::payload($transaction), ['retry_non_idempotent' => false], "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/citizen/{$this->pathSegment($this->citizenId->toString())}/fees/{$this->pathSegment($this->feeId)}/meters/{$this->pathSegment($this->meterId)}/transaction-meter-readings/", 204);

            return true;
        }, "Creating TransactionMeterReading");
    }
}
