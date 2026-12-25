<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MeterType.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\Meters;

use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class MeterType extends NamedEntity {
    protected ?int $id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $name;
    protected ?string $type;
    protected ?string $mechanism;
    protected ?float $nominal_flow_rate;
    protected ?int $count_of_pre_decimal_digits;
    protected ?int $count_of_post_decimal_digits;
    protected ?string $periodicity_of_calibration;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?int {
        return $this->id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getMechanism(): ?string {
        return $this->mechanism ?? null;
    }

    public function getNominalFlowRate(): ?float {
        return $this->nominal_flow_rate ?? null;
    }

    public function getCountOfPreDecimalDigits(): ?int {
        return $this->count_of_pre_decimal_digits ?? null;
    }

    public function getCountOfPostDecimalDigits(): ?int {
        return $this->count_of_post_decimal_digits ?? null;
    }

    public function getPeriodicityOfCalibration(): ?string {
        return $this->periodicity_of_calibration ?? null;
    }
}
