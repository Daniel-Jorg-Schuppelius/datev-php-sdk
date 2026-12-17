<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ODataCollection.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\SmartTransfer;

use APIToolkit\Contracts\Abstracts\NamedValues;
use APIToolkit\Contracts\Interfaces\NamedEntityInterface;
use Psr\Log\LoggerInterface;

/**
 * Liste in der OData-Hülle {"value": [...], "@odata.count": n}; eine bloße Liste
 * wird ebenso gelesen. Die Gesamtzahl liefert die API nur bei $count=true.
 *
 * @template T of NamedEntityInterface
 * @extends NamedValues<T>
 */
abstract class ODataCollection extends NamedValues {
    protected ?int $totalCount = null;

    /**
     * @param mixed $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        if (is_array($data) && !array_is_list($data) && array_key_exists('value', $data)) {
            $count = $data['@odata.count'] ?? null;
            $this->totalCount = is_numeric($count) ? (int) $count : null;
            $data = $data['value'] ?? [];
        }

        parent::__construct($data, $logger);
    }

    public function getTotalCount(): ?int {
        return $this->totalCount;
    }
}
