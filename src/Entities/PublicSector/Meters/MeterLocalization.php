<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MeterLocalization.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\PublicSector\Meters;

use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Contracts\Traits\DateOnlyFormat;
use Psr\Log\LoggerInterface;

class MeterLocalization extends NamedEntity {
    use DateOnlyFormat;

    protected ?string $is_located;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $location_description;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $building;
    protected ?DateTime $last_replacement_date;
    protected ?string $last_replacement_reason;
    protected ?string $comment;
    protected ?string $meter_purpose;
    protected ?string $reading_district;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getIsLocated(): ?string {
        return $this->is_located ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getLocationDescription(): ?string {
        return $this->location_description ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getBuilding(): ?string {
        return $this->building ?? null;
    }

    public function getLastReplacementDate(): ?DateTime {
        return $this->last_replacement_date ?? null;
    }

    public function getMeterPurpose(): ?string {
        return $this->meter_purpose ?? null;
    }

    public function getReadingDistrict(): ?string {
        return $this->reading_district ?? null;
    }

    public function getLastReplacementReason(): ?string {
        return $this->last_replacement_reason ?? null;
    }

    public function getComment(): ?string {
        return $this->comment ?? null;
    }
}
