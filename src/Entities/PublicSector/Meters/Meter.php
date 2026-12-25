<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Meter.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\Meters;

use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class Meter extends NamedEntity {
    use DateOnlyFormat;

    protected ?string $id;
    protected ?string $number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $meter_number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?DateTime $installation_date;
    protected ?string $usagetype;
    protected ?string $effect_on_billing;
    protected ?DateTime $first_date;
    protected ?DateTime $last_date;
    protected ?string $changed_reason;
    protected ?MeterType $meter_type;
    protected ?string $manufacturer;
    protected ?int $year_of_manufacture;
    protected ?int $year_of_calibration;
    protected ?string $owner;
    protected ?string $comment;
    protected ?string $orientation;
    protected ?MeterLocalization $localization;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?string {
        return $this->id ?? null;
    }

    public function getNumber(): ?string {
        return $this->number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getMeterNumber(): ?string {
        return $this->meter_number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getInstallationDate(): ?DateTime {
        return $this->installation_date ?? null;
    }

    public function getMeterType(): ?MeterType {
        return $this->meter_type ?? null;
    }

    public function getManufacturer(): ?string {
        return $this->manufacturer ?? null;
    }

    public function getYearOfManufacture(): ?int {
        return $this->year_of_manufacture ?? null;
    }

    public function getYearOfCalibration(): ?int {
        return $this->year_of_calibration ?? null;
    }

    public function getOwner(): ?string {
        return $this->owner ?? null;
    }

    public function getLocalization(): ?MeterLocalization {
        return $this->localization ?? null;
    }

    public function getUsagetype(): ?string {
        return $this->usagetype ?? null;
    }

    public function getEffectOnBilling(): ?string {
        return $this->effect_on_billing ?? null;
    }

    public function getFirstDate(): ?DateTime {
        return $this->first_date ?? null;
    }

    public function getLastDate(): ?DateTime {
        return $this->last_date ?? null;
    }

    public function getChangedReason(): ?string {
        return $this->changed_reason ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }

    public function getOrientation(): ?string {
        return $this->orientation ?? null;
    }
}
