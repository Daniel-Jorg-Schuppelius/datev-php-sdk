<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AddresseesEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Datev\API\Desktop\Endpoints\ClientMasterData;

use APIToolkit\Contracts\Interfaces\API\EndpointInterfaces\SearchableEndpointInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\ClientMasterData\MasterDataEndpointAbstract;
use Datev\Entities\ClientMasterData\Addressees\{Addressee, AddresseeID, Addressees};
use InvalidArgumentException;

class AddresseesEndpoint extends MasterDataEndpointAbstract implements SearchableEndpointInterface {
    protected string $endpoint = 'addressees';

    /**
     * Ohne $expand (z. B. "*") liefert DATEV Anschriften und Kommunikationsdaten leer.
     */
    public function get(?ID $id = null, ?string $select = null, ?string $expand = null): ?Addressee {
        if (is_null($id)) {
            $this->logErrorAndThrow(InvalidArgumentException::class, 'ID is required');
        }

        return $this->logDebugWithTimer(function () use ($id, $select, $expand) {
            $queryParams = array_filter(['select' => $select, 'expand' => $expand], fn (?string $value): bool => $value !== null && $value !== '');
            $response = parent::getContents($queryParams, [], "{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}");

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Addressee::fromJson($response, self::$logger);
        }, "Fetching Addressee (ID: {$id->toString()})");
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $queryParams
     */
    public function search(array $queryParams = [], array $options = []): ?Addressees {
        return $this->logDebugWithTimer(function () use ($queryParams, $options) {
            $response = parent::getContents($queryParams, $options);

            if (empty($response) || $response === '[]') {
                return null;
            }

            return Addressees::fromJson($response, self::$logger);
        }, 'Searching Addressees');
    }

    /**
     * $nationalRight ("german" oder "austrian") legt das Recht des Adressaten fest;
     * ohne Angabe gilt das des installierten Produkts.
     *
     * @param 'german'|'austrian'|null $nationalRight
     */
    public function create(Addressee $addressee, ?string $nationalRight = null): ?AddresseeID {
        return $this->logDebugWithTimer(function () use ($addressee, $nationalRight) {
            $id = $this->createObject($this->getEndpointUrl(), $addressee, ['national-right' => $nationalRight]);

            return $id === null ? null : new AddresseeID($id);
        }, 'Creating Addressee');
    }

    public function update(ID $id, Addressee $addressee): bool {
        return $this->logDebugWithTimer(
            fn () => $this->updateObject("{$this->getEndpointUrl()}/{$this->pathSegment($id->toString())}", $id, $addressee),
            "Updating Addressee (ID: {$id->toString()})"
        );
    }
}
