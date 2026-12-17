<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Addressee.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Adressat (natürliche oder juristische Person) eines Mandanten.
 */
class Addressee extends NamedEntity {
    protected ?string $id;

    protected ?string $eu_vat_id_country_code;

    protected ?string $eu_vat_id_number;

    protected ?string $economic_identification_number;

    protected ?string $economic_identification_number_differentiator;

    protected ?AdditionalEconomicIdentificationNumberDifferentiators $additional_economic_identification_number_differentiators;

    protected ?string $current_short_name;

    protected ?HistoricalValueStrings $short_names;

    protected ?string $status;

    protected ?string $surrogate_name;

    protected ?string $timestamp;

    protected ?string $type;

    protected ?string $current_company_name;

    protected ?HistoricalValueStrings $company_names;

    protected ?string $date_of_foundation;

    protected ?string $current_legal_form_id;

    protected ?HistoricalValueStrings $legal_form_ids;

    protected ?string $date_of_birth;

    protected ?string $etin;

    protected ?string $firstname;

    protected ?bool $politically_exposed_person;

    protected ?string $sex;

    protected ?string $current_surname;

    protected ?HistoricalValueStrings $surnames;

    protected ?string $tax_identification_number;

    protected ?AddresseeDetail $detail;

    protected ?Addresses $addresses;

    protected ?Communications $communications;

    protected ?BankAccounts $bank_accounts;

    protected ?TaxOffices $tax_offices;

    protected ?Children $children;

    protected ?ContactPersons $contact_persons;

    protected ?LegalRepresentativesOfCompany $legal_representatives_of_company;

    protected ?LegalRepresentativesOfNaturalPerson $legal_representatives_of_natural_person;

    protected ?UltimateBeneficialOwners $ultimate_beneficial_owners;

    protected ?Proprietor $proprietor;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getEuVatIdCountryCode(): ?string {
        return $this->eu_vat_id_country_code ?? null;
    }

    public function getEuVatIdNumber(): ?string {
        return $this->eu_vat_id_number ?? null;
    }

    public function getEconomicIdentificationNumber(): ?string {
        return $this->economic_identification_number ?? null;
    }

    public function getEconomicIdentificationNumberDifferentiator(): ?string {
        return $this->economic_identification_number_differentiator ?? null;
    }

    public function getAdditionalEconomicIdentificationNumberDifferentiators(): ?AdditionalEconomicIdentificationNumberDifferentiators {
        return $this->additional_economic_identification_number_differentiators ?? null;
    }

    public function getCurrentShortName(): ?string {
        return $this->current_short_name ?? null;
    }

    public function getShortNames(): ?HistoricalValueStrings {
        return $this->short_names ?? null;
    }

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    public function getSurrogateName(): ?string {
        return $this->surrogate_name ?? null;
    }

    public function getTimestamp(): ?string {
        return $this->timestamp ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getCurrentCompanyName(): ?string {
        return $this->current_company_name ?? null;
    }

    public function getCompanyNames(): ?HistoricalValueStrings {
        return $this->company_names ?? null;
    }

    public function getDateOfFoundation(): ?string {
        return $this->date_of_foundation ?? null;
    }

    public function getCurrentLegalFormId(): ?string {
        return $this->current_legal_form_id ?? null;
    }

    public function getLegalFormIds(): ?HistoricalValueStrings {
        return $this->legal_form_ids ?? null;
    }

    public function getDateOfBirth(): ?string {
        return $this->date_of_birth ?? null;
    }

    public function getEtin(): ?string {
        return $this->etin ?? null;
    }

    public function getFirstname(): ?string {
        return $this->firstname ?? null;
    }

    public function isPoliticallyExposedPerson(): bool {
        return $this->politically_exposed_person ?? false;
    }

    public function getSex(): ?string {
        return $this->sex ?? null;
    }

    public function getCurrentSurname(): ?string {
        return $this->current_surname ?? null;
    }

    public function getSurnames(): ?HistoricalValueStrings {
        return $this->surnames ?? null;
    }

    public function getTaxIdentificationNumber(): ?string {
        return $this->tax_identification_number ?? null;
    }

    public function getDetail(): ?AddresseeDetail {
        return $this->detail ?? null;
    }

    public function getAddresses(): ?Addresses {
        return $this->addresses ?? null;
    }

    public function getCommunications(): ?Communications {
        return $this->communications ?? null;
    }

    public function getBankAccounts(): ?BankAccounts {
        return $this->bank_accounts ?? null;
    }

    public function getTaxOffices(): ?TaxOffices {
        return $this->tax_offices ?? null;
    }

    public function getChildren(): ?Children {
        return $this->children ?? null;
    }

    public function getContactPersons(): ?ContactPersons {
        return $this->contact_persons ?? null;
    }

    public function getLegalRepresentativesOfCompany(): ?LegalRepresentativesOfCompany {
        return $this->legal_representatives_of_company ?? null;
    }

    public function getLegalRepresentativesOfNaturalPerson(): ?LegalRepresentativesOfNaturalPerson {
        return $this->legal_representatives_of_natural_person ?? null;
    }

    public function getUltimateBeneficialOwners(): ?UltimateBeneficialOwners {
        return $this->ultimate_beneficial_owners ?? null;
    }

    public function getProprietor(): ?Proprietor {
        return $this->proprietor ?? null;
    }
}
