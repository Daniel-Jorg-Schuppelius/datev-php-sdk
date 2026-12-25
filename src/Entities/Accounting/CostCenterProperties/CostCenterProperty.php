<?php
/*
 * Created on   : Sun Nov 03 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostCenterProperty.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\CostCenterProperties;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\Accounting\CostCenterPropertyCharacteristics\CostCenterPropertyCharacteristics;
use Datev\Entities\Accounting\CostCenterPropertyCharacteristics\ID\CostCenterPropertyCharacteristicID;
use Psr\Log\LoggerInterface;

class CostCenterProperty extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?CostCenterPropertyID $id;
    protected ?CostCenterPropertyCharacteristicID $characteristic_id;
    protected ?string $description;
    protected ?CostCenterPropertyCharacteristics $characteristics;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?CostCenterPropertyID {
        return $this->id ?? null;
    }

    public function getCharacteristics(): ?CostCenterPropertyCharacteristics {
        return $this->characteristics ?? null;
    }

    public function getCharacteristicID(): ?CostCenterPropertyCharacteristicID {
        return $this->characteristic_id ?? null;
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }
}
