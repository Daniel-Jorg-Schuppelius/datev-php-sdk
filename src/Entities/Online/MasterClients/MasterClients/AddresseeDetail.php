<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AddresseeDetail.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Detailangaben eines Adressaten (Person oder Unternehmen).
 */
class AddresseeDetail extends NamedEntity {
    protected ?string $complimentary_close;

    protected ?string $correspondence_title;

    protected ?string $national_right;

    protected ?string $note;

    protected ?string $salutation;

    protected ?string $current_code_of_classification_of_economic_activities_2025;

    protected ?HistoricalValueStrings $codes_of_classification_of_economic_activities_2025;

    protected ?string $current_description_of_classification_of_economic_activities_2025;

    protected ?HistoricalValueStrings $descriptions_of_classification_of_economic_activities_2025;

    protected ?string $current_mad_code_of_classification_of_economic_activities_2025;

    protected ?HistoricalValueStrings $mad_codes_of_classification_of_economic_activities_2025;

    protected ?string $current_code_of_classification_of_economic_activities_2008;

    protected ?HistoricalValueStrings $codes_of_classification_of_economic_activities_2008;

    protected ?string $current_description_of_classification_of_economic_activities_2008;

    protected ?HistoricalValueStrings $descriptions_of_classification_of_economic_activities_2008;

    protected ?string $current_mad_code_of_classification_of_economic_activities_2008;

    protected ?HistoricalValueStrings $mad_codes_of_classification_of_economic_activities_2008;

    protected ?string $current_code_of_classification_of_economic_activities_2003;

    protected ?HistoricalValueStrings $codes_of_classification_of_economic_activities_2003;

    protected ?string $current_description_of_classification_of_economic_activities_2003;

    protected ?HistoricalValueStrings $descriptions_of_classification_of_economic_activities_2003;

    protected ?string $current_mad_code_of_classification_of_economic_activities_2003;

    protected ?HistoricalValueStrings $mad_codes_of_classification_of_economic_activities_2003;

    protected ?string $current_country_of_head_office;

    protected ?HistoricalValueStrings $countries_of_head_office;

    protected ?string $date_of_memorandum_of_association;

    protected ?string $current_distribution_of_profit;

    protected ?HistoricalValueStrings $distributions_of_profit;

    protected ?string $current_enterprise_purpose;

    protected ?HistoricalValueStrings $enterprise_purposes;

    protected ?int $current_federal_state_mad_of_legal_person;

    protected ?HistoricalValueIntegers $federal_states_mad_of_legal_person;

    protected ?string $current_federal_state_of_legal_person;

    protected ?HistoricalValueStrings $federal_states_of_legal_person;

    protected ?string $current_fiscal_year;

    protected ?HistoricalValueStrings $fiscal_years;

    protected ?string $current_kind_of_register_court;

    protected ?HistoricalValueStrings $kind_of_register_courts;

    protected ?string $current_location_of_head_office;

    protected ?HistoricalValueStrings $locations_of_head_office;

    protected ?string $current_name_of_register_court;

    protected ?HistoricalValueStrings $names_of_register_court;

    protected ?string $current_registered_company_name;

    protected ?HistoricalValueStrings $registered_company_names;

    protected ?string $registration_date;

    protected ?string $current_registration_number;

    protected ?HistoricalValueStrings $registration_numbers;

    protected ?string $current_three_lined_company_name_first_line;

    protected ?HistoricalValueStrings $three_lined_company_names_first_line;

    protected ?string $current_three_lined_company_name_second_line;

    protected ?HistoricalValueStrings $three_lined_company_names_second_line;

    protected ?string $current_three_lined_company_name_third_line;

    protected ?HistoricalValueStrings $three_lined_company_names_third_line;

    protected ?string $current_two_lined_company_name_first_line;

    protected ?HistoricalValueStrings $two_lined_company_names_first_line;

    protected ?string $current_two_lined_company_name_second_line;

    protected ?HistoricalValueStrings $two_lined_company_names_second_line;

    protected ?string $winding_up_date;

    protected ?string $winding_up_proceedings;

    protected ?string $all_first_names;

    protected ?string $birth_name;

    protected ?string $current_consideration;

    protected ?HistoricalValueStrings $considerations;

    protected ?string $country_of_birth;

    protected ?string $date_of_death;

    protected ?string $date_of_expiry;

    protected ?string $date_of_issue;

    protected ?string $degree;

    protected ?string $current_federal_state_of_natural_person;

    protected ?HistoricalValueStrings $federal_states_of_natural_person;

    protected ?string $identification_number;

    protected ?string $issuing_authority;

    protected ?string $current_job_title;

    protected ?HistoricalValueStrings $job_titles;

    protected ?string $legitimation_comment;

    protected ?string $current_marital_status;

    protected ?HistoricalValueStrings $marital_statuses;

    protected ?string $name_prefix;

    protected ?string $nationality;

    protected ?OtherNationalities $other_nationalities;

    protected ?string $paper_of_identity;

    protected ?string $pension_insurance_institute;

    protected ?string $place_of_birth;

    protected ?string $register_of_births_number;

    protected ?string $register_office_of_birth;

    protected ?string $social_security_number;

    protected ?string $title_of_nobility;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getComplimentaryClose(): ?string {
        return $this->complimentary_close ?? null;
    }

    public function getCorrespondenceTitle(): ?string {
        return $this->correspondence_title ?? null;
    }

    public function getNationalRight(): ?string {
        return $this->national_right ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getSalutation(): ?string {
        return $this->salutation ?? null;
    }

    public function getCurrentCodeOfClassificationOfEconomicActivities2025(): ?string {
        return $this->current_code_of_classification_of_economic_activities_2025 ?? null;
    }

    public function getCodesOfClassificationOfEconomicActivities2025(): ?HistoricalValueStrings {
        return $this->codes_of_classification_of_economic_activities_2025 ?? null;
    }

    public function getCurrentDescriptionOfClassificationOfEconomicActivities2025(): ?string {
        return $this->current_description_of_classification_of_economic_activities_2025 ?? null;
    }

    public function getDescriptionsOfClassificationOfEconomicActivities2025(): ?HistoricalValueStrings {
        return $this->descriptions_of_classification_of_economic_activities_2025 ?? null;
    }

    public function getCurrentMadCodeOfClassificationOfEconomicActivities2025(): ?string {
        return $this->current_mad_code_of_classification_of_economic_activities_2025 ?? null;
    }

    public function getMadCodesOfClassificationOfEconomicActivities2025(): ?HistoricalValueStrings {
        return $this->mad_codes_of_classification_of_economic_activities_2025 ?? null;
    }

    public function getCurrentCodeOfClassificationOfEconomicActivities2008(): ?string {
        return $this->current_code_of_classification_of_economic_activities_2008 ?? null;
    }

    public function getCodesOfClassificationOfEconomicActivities2008(): ?HistoricalValueStrings {
        return $this->codes_of_classification_of_economic_activities_2008 ?? null;
    }

    public function getCurrentDescriptionOfClassificationOfEconomicActivities2008(): ?string {
        return $this->current_description_of_classification_of_economic_activities_2008 ?? null;
    }

    public function getDescriptionsOfClassificationOfEconomicActivities2008(): ?HistoricalValueStrings {
        return $this->descriptions_of_classification_of_economic_activities_2008 ?? null;
    }

    public function getCurrentMadCodeOfClassificationOfEconomicActivities2008(): ?string {
        return $this->current_mad_code_of_classification_of_economic_activities_2008 ?? null;
    }

    public function getMadCodesOfClassificationOfEconomicActivities2008(): ?HistoricalValueStrings {
        return $this->mad_codes_of_classification_of_economic_activities_2008 ?? null;
    }

    public function getCurrentCodeOfClassificationOfEconomicActivities2003(): ?string {
        return $this->current_code_of_classification_of_economic_activities_2003 ?? null;
    }

    public function getCodesOfClassificationOfEconomicActivities2003(): ?HistoricalValueStrings {
        return $this->codes_of_classification_of_economic_activities_2003 ?? null;
    }

    public function getCurrentDescriptionOfClassificationOfEconomicActivities2003(): ?string {
        return $this->current_description_of_classification_of_economic_activities_2003 ?? null;
    }

    public function getDescriptionsOfClassificationOfEconomicActivities2003(): ?HistoricalValueStrings {
        return $this->descriptions_of_classification_of_economic_activities_2003 ?? null;
    }

    public function getCurrentMadCodeOfClassificationOfEconomicActivities2003(): ?string {
        return $this->current_mad_code_of_classification_of_economic_activities_2003 ?? null;
    }

    public function getMadCodesOfClassificationOfEconomicActivities2003(): ?HistoricalValueStrings {
        return $this->mad_codes_of_classification_of_economic_activities_2003 ?? null;
    }

    public function getCurrentCountryOfHeadOffice(): ?string {
        return $this->current_country_of_head_office ?? null;
    }

    public function getCountriesOfHeadOffice(): ?HistoricalValueStrings {
        return $this->countries_of_head_office ?? null;
    }

    public function getDateOfMemorandumOfAssociation(): ?string {
        return $this->date_of_memorandum_of_association ?? null;
    }

    public function getCurrentDistributionOfProfit(): ?string {
        return $this->current_distribution_of_profit ?? null;
    }

    public function getDistributionsOfProfit(): ?HistoricalValueStrings {
        return $this->distributions_of_profit ?? null;
    }

    public function getCurrentEnterprisePurpose(): ?string {
        return $this->current_enterprise_purpose ?? null;
    }

    public function getEnterprisePurposes(): ?HistoricalValueStrings {
        return $this->enterprise_purposes ?? null;
    }

    public function getCurrentFederalStateMadOfLegalPerson(): ?int {
        return $this->current_federal_state_mad_of_legal_person ?? null;
    }

    public function getFederalStatesMadOfLegalPerson(): ?HistoricalValueIntegers {
        return $this->federal_states_mad_of_legal_person ?? null;
    }

    public function getCurrentFederalStateOfLegalPerson(): ?string {
        return $this->current_federal_state_of_legal_person ?? null;
    }

    public function getFederalStatesOfLegalPerson(): ?HistoricalValueStrings {
        return $this->federal_states_of_legal_person ?? null;
    }

    public function getCurrentFiscalYear(): ?string {
        return $this->current_fiscal_year ?? null;
    }

    public function getFiscalYears(): ?HistoricalValueStrings {
        return $this->fiscal_years ?? null;
    }

    public function getCurrentKindOfRegisterCourt(): ?string {
        return $this->current_kind_of_register_court ?? null;
    }

    public function getKindOfRegisterCourts(): ?HistoricalValueStrings {
        return $this->kind_of_register_courts ?? null;
    }

    public function getCurrentLocationOfHeadOffice(): ?string {
        return $this->current_location_of_head_office ?? null;
    }

    public function getLocationsOfHeadOffice(): ?HistoricalValueStrings {
        return $this->locations_of_head_office ?? null;
    }

    public function getCurrentNameOfRegisterCourt(): ?string {
        return $this->current_name_of_register_court ?? null;
    }

    public function getNamesOfRegisterCourt(): ?HistoricalValueStrings {
        return $this->names_of_register_court ?? null;
    }

    public function getCurrentRegisteredCompanyName(): ?string {
        return $this->current_registered_company_name ?? null;
    }

    public function getRegisteredCompanyNames(): ?HistoricalValueStrings {
        return $this->registered_company_names ?? null;
    }

    public function getRegistrationDate(): ?string {
        return $this->registration_date ?? null;
    }

    public function getCurrentRegistrationNumber(): ?string {
        return $this->current_registration_number ?? null;
    }

    public function getRegistrationNumbers(): ?HistoricalValueStrings {
        return $this->registration_numbers ?? null;
    }

    public function getCurrentThreeLinedCompanyNameFirstLine(): ?string {
        return $this->current_three_lined_company_name_first_line ?? null;
    }

    public function getThreeLinedCompanyNamesFirstLine(): ?HistoricalValueStrings {
        return $this->three_lined_company_names_first_line ?? null;
    }

    public function getCurrentThreeLinedCompanyNameSecondLine(): ?string {
        return $this->current_three_lined_company_name_second_line ?? null;
    }

    public function getThreeLinedCompanyNamesSecondLine(): ?HistoricalValueStrings {
        return $this->three_lined_company_names_second_line ?? null;
    }

    public function getCurrentThreeLinedCompanyNameThirdLine(): ?string {
        return $this->current_three_lined_company_name_third_line ?? null;
    }

    public function getThreeLinedCompanyNamesThirdLine(): ?HistoricalValueStrings {
        return $this->three_lined_company_names_third_line ?? null;
    }

    public function getCurrentTwoLinedCompanyNameFirstLine(): ?string {
        return $this->current_two_lined_company_name_first_line ?? null;
    }

    public function getTwoLinedCompanyNamesFirstLine(): ?HistoricalValueStrings {
        return $this->two_lined_company_names_first_line ?? null;
    }

    public function getCurrentTwoLinedCompanyNameSecondLine(): ?string {
        return $this->current_two_lined_company_name_second_line ?? null;
    }

    public function getTwoLinedCompanyNamesSecondLine(): ?HistoricalValueStrings {
        return $this->two_lined_company_names_second_line ?? null;
    }

    public function getWindingUpDate(): ?string {
        return $this->winding_up_date ?? null;
    }

    public function getWindingUpProceedings(): ?string {
        return $this->winding_up_proceedings ?? null;
    }

    public function getAllFirstNames(): ?string {
        return $this->all_first_names ?? null;
    }

    public function getBirthName(): ?string {
        return $this->birth_name ?? null;
    }

    public function getCurrentConsideration(): ?string {
        return $this->current_consideration ?? null;
    }

    public function getConsiderations(): ?HistoricalValueStrings {
        return $this->considerations ?? null;
    }

    public function getCountryOfBirth(): ?string {
        return $this->country_of_birth ?? null;
    }

    public function getDateOfDeath(): ?string {
        return $this->date_of_death ?? null;
    }

    public function getDateOfExpiry(): ?string {
        return $this->date_of_expiry ?? null;
    }

    public function getDateOfIssue(): ?string {
        return $this->date_of_issue ?? null;
    }

    public function getDegree(): ?string {
        return $this->degree ?? null;
    }

    public function getCurrentFederalStateOfNaturalPerson(): ?string {
        return $this->current_federal_state_of_natural_person ?? null;
    }

    public function getFederalStatesOfNaturalPerson(): ?HistoricalValueStrings {
        return $this->federal_states_of_natural_person ?? null;
    }

    public function getIdentificationNumber(): ?string {
        return $this->identification_number ?? null;
    }

    public function getIssuingAuthority(): ?string {
        return $this->issuing_authority ?? null;
    }

    public function getCurrentJobTitle(): ?string {
        return $this->current_job_title ?? null;
    }

    public function getJobTitles(): ?HistoricalValueStrings {
        return $this->job_titles ?? null;
    }

    public function getLegitimationComment(): ?string {
        return $this->legitimation_comment ?? null;
    }

    public function getCurrentMaritalStatus(): ?string {
        return $this->current_marital_status ?? null;
    }

    public function getMaritalStatuses(): ?HistoricalValueStrings {
        return $this->marital_statuses ?? null;
    }

    public function getNamePrefix(): ?string {
        return $this->name_prefix ?? null;
    }

    public function getNationality(): ?string {
        return $this->nationality ?? null;
    }

    public function getOtherNationalities(): ?OtherNationalities {
        return $this->other_nationalities ?? null;
    }

    public function getPaperOfIdentity(): ?string {
        return $this->paper_of_identity ?? null;
    }

    public function getPensionInsuranceInstitute(): ?string {
        return $this->pension_insurance_institute ?? null;
    }

    public function getPlaceOfBirth(): ?string {
        return $this->place_of_birth ?? null;
    }

    public function getRegisterOfBirthsNumber(): ?string {
        return $this->register_of_births_number ?? null;
    }

    public function getRegisterOfficeOfBirth(): ?string {
        return $this->register_office_of_birth ?? null;
    }

    public function getSocialSecurityNumber(): ?string {
        return $this->social_security_number ?? null;
    }

    public function getTitleOfNobility(): ?string {
        return $this->title_of_nobility ?? null;
    }
}
