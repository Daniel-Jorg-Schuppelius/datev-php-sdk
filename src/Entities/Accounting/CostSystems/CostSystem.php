<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : CostSystem.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Accounting\CostSystems;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class CostSystem extends NamedEntity implements IdentifiableNamedEntityInterface {
    protected ?CostSystemID $id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $caption;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $cost_system_type;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?int $cost_length;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?bool $is_active;
    protected ?string $short_name;
    protected ?bool $is_activated_for_postings;
    protected ?string $cost_field;
    protected ?float $number;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?CostSystemID {
        return $this->id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getCaption(): ?string {
        return $this->caption ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getCostSystemType(): ?string {
        return $this->cost_system_type ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getCostLength(): ?int {
        return $this->cost_length ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function isActive(): ?bool {
        return $this->is_active ?? null;
    }

    public function getShortName(): ?string {
        return $this->short_name ?? null;
    }

    public function isActivatedForPostings(): ?bool {
        return $this->is_activated_for_postings ?? null;
    }

    public function getCostField(): ?string {
        return $this->cost_field ?? null;
    }

    public function getNumber(): ?float {
        return $this->number ?? null;
    }
}
