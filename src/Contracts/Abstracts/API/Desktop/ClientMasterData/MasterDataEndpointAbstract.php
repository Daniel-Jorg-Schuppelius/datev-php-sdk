<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MasterDataEndpointAbstract.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Abstracts\API\Desktop\ClientMasterData;

use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use APIToolkit\Entities\ID;
use Datev\Contracts\Abstracts\API\Desktop\EndpointAbstract;

/**
 * Schreibwege der Stammdaten-API: Anlegen und Ändern antworten mit 204, die ID eines
 * neuen Objekts steht im Link-Header.
 */
abstract class MasterDataEndpointAbstract extends EndpointAbstract {
    protected string $endpointPrefix = 'master-data/v1';

    /**
     * Die ID vergibt DATEV; die Spec verbietet sie im POST.
     *
     * @param array<string, scalar|null> $queryParams
     */
    protected function createObject(string $urlPath, NamedEntityInterface $entity, array $queryParams = []): ?string {
        $payload = self::payload($entity);
        unset($payload['id']);
        return $this->createResource(self::withQuery($urlPath, $queryParams), $payload, 204)['id'];
    }

    /**
     * Die Spec verlangt die ID auch im Body; sie folgt dem Pfad.
     */
    protected function updateObject(string $urlPath, ID $id, NamedEntityInterface $entity): bool {
        return parent::putContents(['id' => $id->toString()] + self::payload($entity), [], $urlPath, 204) === 'success';
    }
}
