<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MasterClientSearch.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Abruf mehrerer Mandanten über ihre IDs (POST /master-clients/search).
 */
class MasterClientSearch extends NamedEntity {
    /** @var list<string>|null */
    protected ?array $ids;

    protected ?IdsAndEtags $ids_and_updated;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    /**
     * @return list<string>
     */
    public function getIds(): array {
        return $this->ids ?? [];
    }

    public function getIdsAndUpdated(): ?IdsAndEtags {
        return $this->ids_and_updated ?? null;
    }
}
