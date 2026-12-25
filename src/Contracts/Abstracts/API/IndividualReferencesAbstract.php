<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IndividualReferencesAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\Contracts\Abstracts\API;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\DocumentManagement\IndividualReferences\{IndividualReference, IndividualReferences};
use InvalidArgumentException;

abstract class IndividualReferencesAbstract extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'dms/v2';
    protected string $endpoint = 'individual-references';

    public function get(?ID $id = null): ?IndividualReference {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }
        $result = $this->search()?->getFirstValue("id", $id->toString());

        return $result;
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?IndividualReferences {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return IndividualReferences::fromJson($response, self::$logger);
        }, 'Searching IndividualReferences');
    }

    /**
     * Laut Spec antwortet DATEV mit einer Liste; geliefert wird ihr erster Eintrag.
     * Nie wiederholt: ein zweiter Versuch legte den Wert doppelt an.
     */
    public function create(IndividualReference $reference): ?IndividualReference {
        return $this->logDebugWithTimer(function () use ($reference) {
            $payload = self::payload($reference);
            unset($payload['id']);
            $response = parent::postContents($payload, ['retry_non_idempotent' => false], $this->getEndpointUrl(), 200);

            if ($response === '' || $response === '[]') {
                return null;
            }

            if (str_starts_with(ltrim($response), '[')) {
                return IndividualReferences::fromJson($response, self::$logger)->getValues()[0] ?? null;
            }

            return IndividualReference::fromJson($response, self::$logger);
        }, 'Creating IndividualReference');
    }

    /**
     * Die Spec verlangt die ID auch im Body; sie folgt dem Pfad.
     */
    public function update(ID $id, IndividualReference $reference): bool {
        return $this->logDebugWithTimer(
            fn () => parent::putContents(['id' => $id->toString()] + self::payload($reference), [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", 204) === 'success',
            "Updating IndividualReference (ID: {$id->toString()})"
        );
    }

    public function delete(ID $id): bool {
        return $this->logDebugWithTimer(
            fn () => parent::deleteContents([], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}") === 'success',
            "Deleting IndividualReference (ID: {$id->toString()})"
        );
    }
}
