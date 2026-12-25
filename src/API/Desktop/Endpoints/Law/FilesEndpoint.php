<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : FilesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Desktop\Endpoints\Law;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;
use Datev\Entities\Law\Budgets\Budget;
use Datev\Entities\Law\CustomFields\CustomFields;
use Datev\Entities\Law\Files\{LawFile, LawFiles};
use Datev\Entities\Law\LevelsOfJurisdiction\LevelsOfJurisdiction;
use Datev\Entities\Law\Parties\{Parties, PartyID};
use InvalidArgumentException;

class FilesEndpoint extends EndpointAbstract implements SearchableEndpointInterface {
    protected string $endpointPrefix = 'law/v1';
    protected string $endpoint = 'files';

    public function get(?ID $id = null): ?LawFile {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return LawFile::fromJson($response, self::$logger);
        }, "Fetching LawFile (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?LawFiles {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return LawFiles::fromJson($response, self::$logger);
        }, 'Searching LawFiles');
    }

    /**
     * Vorblatt der Akte als HTML; eine JSON-Fassung kennt die Spec nicht.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getReferenceSheet(ID $id, array $queryParams = []): ?string {
        return $this->logDebugWithTimer(function () use ($id, $queryParams) {
            $response = parent::getContents($queryParams, ['headers' => ['Accept' => 'text/html']], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}/reference-sheet");

            return $response === '' ? null : $response;
        }, "Fetching ReferenceSheet for LawFile (ID: {$id->toString()})");
    }

    public function getLevelsOfJurisdiction(ID $id): ?LevelsOfJurisdiction {
        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}/levels-of-jurisdiction");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return LevelsOfJurisdiction::fromJson($response, self::$logger);
        }, "Fetching LevelsOfJurisdiction for LawFile (ID: {$id->toString()})");
    }

    public function getCustomFields(ID $id): ?CustomFields {
        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}/custom-fields");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CustomFields::fromJson($response, self::$logger);
        }, "Fetching CustomFields for LawFile (ID: {$id->toString()})");
    }

    public function getParties(ID $id): ?Parties {
        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}/parties");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Parties::fromJson($response, self::$logger);
        }, "Fetching Parties for LawFile (ID: {$id->toString()})");
    }

    public function getPartyCustomFields(ID $fileId, PartyID $partyId): ?CustomFields {
        return $this->logDebugWithTimer(function () use ($fileId, $partyId) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($fileId->toString())}/parties/{$this->pathSegment($partyId->toString())}/custom-fields");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return CustomFields::fromJson($response, self::$logger);
        }, "Fetching CustomFields for Party (FileID: {$fileId->toString()}, PartyID: {$partyId})");
    }

    public function getBudget(ID $id): ?Budget {
        return $this->logDebugWithTimer(function () use ($id) {
            $response = parent::getContents([], [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}/budget");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Budget::fromJson($response, self::$logger);
        }, "Fetching Budget for LawFile (ID: {$id->toString()})");
    }
}
