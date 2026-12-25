<?php
/*
 * Created on   : Sat Dec 28 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PostingProposalsOutgoingInvoicesBatchEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Accounting;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\Accounting\AccountingEndpointAbstract;
use Datev\Contracts\Interfaces\API\PostableEndpointInterface;
use InvalidArgumentException;

class PostingProposalsOutgoingInvoicesBatchEndpoint extends AccountingEndpointAbstract implements PostableEndpointInterface {
    protected string $endpointPrefix = 'accounting/v1';
    protected string $endpoint = 'clients';

    protected ID $clientId;
    protected ID $fiscalYearId;

    public function get(?ID $id = null): ?NamedEntityInterface {
        return null;
    }

    public function setClientId(ID $clientId): void {
        $this->clientId = $clientId;
    }

    public function setFiscalYearId(ID $fiscalYearId): void {
        $this->fiscalYearId = $fiscalYearId;
    }

    protected function getBaseUrl(): string {
        if (!isset($this->clientId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        if (!isset($this->fiscalYearId)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Fiscal Year ID is required');
        }

        return "{$this->getEndpointUrl()}/{$this->pathSegment($this->clientId->toString())}/fiscal-years/{$this->pathSegment($this->fiscalYearId->toString())}/posting-proposals-outgoing-invoices/batch";
    }

    /**
     * Auch eine Antwort mit 201 kann gescheiterte Sätze enthalten, 409 trägt dieselbe Antwort;
     * welche, steht unter 'failed'.
     *
     * @param array<array-key, mixed> $data
     * @return array<array-key, mixed>
     */
    public function create($data): ?array {
        return $this->logDebugWithTimer(function () use ($data) {
            $response = $this->batchContents(fn (): string => parent::postContents($data, ['retry_non_idempotent' => false], $this->getBaseUrl(), [201, 409]));

            if (empty($response) || $response === '[]') {
                return null;
            }

            return json_decode($response, true);
        }, 'Creating PostingProposals (OutgoingInvoices Batch)');
    }
}
