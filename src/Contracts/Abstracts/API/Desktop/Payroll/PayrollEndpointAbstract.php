<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PayrollEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Desktop\Payroll;

use APIToolkit\Contracts\Abstracts\NamedValues;
use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Entities\ID;
use DateTimeImmutable;
use DateTimeInterface;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\BatchResponse\BatchResponse;
use Datev\Entities\Payroll\BatchResponse\Succeeded\CreatedID;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;

abstract class PayrollEndpointAbstract extends EndpointAbstract {
    protected string $endpointPrefix = 'hr/v3';
    protected string $endpoint = 'clients/{client-id}';

    protected ClientID $clientID;
    protected ?DateTimeInterface $referenceDate = null;

    /**
     * Ohne $clientID vor dem ersten Aufruf setClientID() verwenden.
     */
    public function __construct(ApiClientInterface $client, ?LoggerInterface $logger = null, ?ClientID $clientID = null) {
        parent::__construct($client, $logger);
        if ($clientID !== null) {
            $this->clientID = $clientID;
        }
    }

    public function get(?ID $id = null): ?NamedEntityInterface {
        return null;
    }

    public function getClientID(): ClientID {
        if (!isset($this->clientID)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'Client ID is required');
        }

        return $this->clientID;
    }

    public function setClientID(ClientID $clientID): void {
        $this->clientID = $clientID;
    }

    /**
     * Stichtag für alle Abfragen dieses Endpunkts; ohne Angabe gilt der heutige Tag.
     */
    public function setReferenceDate(?DateTimeInterface $referenceDate): void {
        $this->referenceDate = $referenceDate;
    }

    /**
     * Laut Spec verlangt jede Operation der Lohn-API reference-date (yyyy-mm-dd).
     *
     * @param array<string, mixed> $queryParams
     * @param array<string, mixed> $options
     */
    protected function getContents(array $queryParams = [], array $options = [], ?string $urlPath = null, int|array $statusCode = 200): string {
        $queryParams['reference-date'] = $this->referenceDateParameter($queryParams['reference-date'] ?? null);

        return parent::getContents($queryParams, $options, $urlPath, $statusCode);
    }

    /**
     * @param array<int|string, mixed> $data
     * @param array<string, mixed> $options
     * @param int|array<int, int> $statusCode
     */
    protected function postContents(array $data = [], array $options = [], ?string $urlPath = null, int|array $statusCode = 201): string {
        return parent::postContents($data, $options, $this->withReferenceDate($urlPath), $statusCode);
    }

    /**
     * @param array<int|string, mixed> $data
     * @param array<string, mixed> $options
     * @param int|array<int, int> $statusCode
     */
    protected function putContents(array $data = [], array $options = [], ?string $urlPath = null, int|array $statusCode = 200): string {
        return parent::putContents($data, $options, $this->withReferenceDate($urlPath), $statusCode);
    }

    /**
     * @param array<string, mixed> $options
     * @param int|array<int, int> $statusCode
     */
    protected function deleteContents(array $options = [], ?string $urlPath = null, int|array $statusCode = 204): string {
        return parent::deleteContents($options, $this->withReferenceDate($urlPath), $statusCode);
    }

    /**
     * Pfad der Ressource dieses Endpunkts beim Mandanten: {suffix}[/{id}].
     */
    protected function resourceUrl(?ID $id = null): string {
        return "{$this->getEndpointUrl()}/{$this->endpointSuffix}" . ($id === null ? '' : "/{$this->pathSegment($id->toString())}");
    }

    /**
     * Pfad der Ressource dieses Endpunkts je Mitarbeiter: employees/{employee-id}/{suffix}[/{id}].
     */
    protected function employeeUrl(ID $employeeId, ?ID $id = null): string {
        return "{$this->getEndpointUrl()}/employees/{$this->pathSegment($employeeId->toString())}/{$this->endpointSuffix}" . ($id === null ? '' : "/{$this->pathSegment($id->toString())}");
    }

    /**
     * Legt ein Objekt an und liefert die neue ID (New-object-id). Ein POST wird nie
     * wiederholt: kam die Antwort nur nicht an, entstünde ein Duplikat. Die
     * …-without-id-Schemas der Spec unterscheiden sich nur durch das fehlende id.
     */
    protected function createObject(string $urlPath, NamedEntityInterface $entity, bool $withId = false): ?CreatedID {
        $payload = self::payload($entity);
        if (!$withId) {
            unset($payload['id']);
        }

        // 201 laut Spec; POST /employees/{employee-id}/month-records nennt 200.
        $response = $this->postContents($payload, ['retry_non_idempotent' => false], $urlPath, [200, 201]);

        if ($response === '' || $response === '[]') {
            return null;
        }

        return CreatedID::fromJson($response, self::$logger);
    }

    /**
     * POST einer Liste. DATEV antwortet auch dann mit 201, wenn alle Sätze scheitern;
     * welche gescheitert sind, steht in BatchResponse::getFailed().
     *
     * @param NamedValues<NamedEntityInterface> $values
     */
    protected function createObjects(string $urlPath, NamedValues $values): ?BatchResponse {
        $response = $this->postContents(self::payload($values), ['retry_non_idempotent' => false], $urlPath);

        if ($response === '' || $response === '[]') {
            return null;
        }

        return BatchResponse::fromJson($response, self::$logger);
    }

    /**
     * PUT auf eine Liste. DATEV antwortet auch dann mit 200, wenn alle Sätze scheitern;
     * welche gescheitert sind, steht in BatchResponse::getFailed().
     *
     * @param NamedValues<NamedEntityInterface> $values
     */
    protected function updateObjects(string $urlPath, NamedValues $values): ?BatchResponse {
        $response = $this->putContents(self::payload($values), [], $urlPath);

        if ($response === '' || $response === '[]') {
            return null;
        }

        return BatchResponse::fromJson($response, self::$logger);
    }

    private function withReferenceDate(?string $urlPath): string {
        return self::withQuery($urlPath ?? $this->getEndpointUrl(), ['reference-date' => $this->referenceDateParameter(null)]);
    }

    private function referenceDateParameter(mixed $referenceDate): string {
        $referenceDate ??= $this->referenceDate ?? new DateTimeImmutable;

        if ($referenceDate instanceof DateTimeInterface) {
            $referenceDate = $referenceDate->format('Y-m-d');
        }

        if (!is_string($referenceDate) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $referenceDate) !== 1) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'reference-date must be in the format yyyy-mm-dd');
        }

        return $referenceDate;
    }

    protected function getEndpointUrl(): string {
        $url = parent::getEndpointUrl();
        $url = str_replace('{client-id}', self::pathSegment($this->getClientID()->toString()), $url);
        return rtrim($url, '/');
    }
}
