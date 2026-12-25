<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TransactionCommunicationsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\PublicSector;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\{GUID, ID};
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\PublicSector\TransactionCommunications\{TransactionCommunication, TransactionCommunications};
use InvalidArgumentException;

class TransactionCommunicationsEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'public-sector/v1';
    protected string $endpoint = 'clients';

    protected GUID $clientId;
    protected GUID $citizenId;

    public function setClientId(GUID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setCitizenId(GUID $citizenId): void {
        $this->citizenId = $citizenId;
    }

    public function get(?ID $id = null): ?TransactionCommunication {
        if (is_null($id)) {
            return null;
        }
        return $this->getById((int) $id->toString());
    }

    public function getById(?int $transactionId = null): ?TransactionCommunication {
        if (!isset($this->clientId) || !isset($this->citizenId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID and Citizen ID are required');
        }

        if (is_null($transactionId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Transaction ID is required');
        }

        return $this->logDebugWithTimer(function () use ($transactionId) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/citizen/{$this->pathSegment($this->citizenId->toString())}/transaction-communications/{$this->pathSegment($transactionId)}/");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TransactionCommunication::fromJson($response, self::$logger);
        }, "Fetching TransactionCommunication (ID: {$transactionId})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?TransactionCommunications {
        if (!isset($this->clientId) || !isset($this->citizenId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID and Citizen ID are required');
        }

        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options, "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/citizen/{$this->pathSegment($this->citizenId->toString())}/transaction-communications/");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TransactionCommunications::fromJson($response, self::$logger);
        }, "Searching TransactionCommunications");
    }

    public function create(TransactionCommunication $transaction): bool {
        if (!isset($this->clientId) || !isset($this->citizenId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID and Citizen ID are required');
        }

        return $this->logDebugWithTimer(function () use ($transaction) {
            parent::postContents(self::payload($transaction), ['retry_non_idempotent' => false], "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/citizen/{$this->pathSegment($this->citizenId->toString())}/transaction-communications/", 204);

            return true;
        }, "Creating TransactionCommunication");
    }
}
