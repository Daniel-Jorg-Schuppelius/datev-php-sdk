<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TaxOffice.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Zuständiges Finanzamt mit Steuernummer.
 */
class TaxOffice extends NamedEntity {
    protected ?string $id;

    protected ?string $country_code;

    protected ?string $note;

    protected ?string $tax_number;

    protected ?string $tax_number_standardized;

    protected ?string $tax_office_name;

    protected ?int $tax_office_number;

    protected ?string $valid_from;

    protected ?string $valid_to;

    protected ?bool $currently_valid;

    protected ?bool $is_competent_for_operational_income_tax;

    protected ?bool $is_competent_for_turnover_tax;

    protected ?bool $is_competent_for_wage_tax;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getCountryCode(): ?string {
        return $this->country_code ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getTaxNumber(): ?string {
        return $this->tax_number ?? null;
    }

    public function getTaxNumberStandardized(): ?string {
        return $this->tax_number_standardized ?? null;
    }

    public function getTaxOfficeName(): ?string {
        return $this->tax_office_name ?? null;
    }

    public function getTaxOfficeNumber(): ?int {
        return $this->tax_office_number ?? null;
    }

    public function getValidFrom(): ?string {
        return $this->valid_from ?? null;
    }

    public function getValidTo(): ?string {
        return $this->valid_to ?? null;
    }

    public function isCurrentlyValid(): bool {
        return $this->currently_valid ?? false;
    }

    public function isCompetentForOperationalIncomeTax(): bool {
        return $this->is_competent_for_operational_income_tax ?? false;
    }

    public function isCompetentForTurnoverTax(): bool {
        return $this->is_competent_for_turnover_tax ?? false;
    }

    public function isCompetentForWageTax(): bool {
        return $this->is_competent_for_wage_tax ?? false;
    }
}
