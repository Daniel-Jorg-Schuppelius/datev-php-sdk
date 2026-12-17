<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Container.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\Online\MasterClients\MasterClients;

use APIToolkit\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

/**
 * Mandantenhülle mit Adressaten, Ehen sowie Rechnungs- und Korrespondenzempfänger.
 */
class Container extends NamedEntity {
    protected ?string $id;

    protected ?string $client_since;

    protected ?string $client_to;

    protected ?string $name;

    protected ?string $differing_name;

    protected ?int $number;

    protected ?int $consultant_number;

    protected ?int $business_partner_id;

    protected ?string $note;

    protected ?string $legal_person_id;

    protected ?string $natural_person_id;

    protected ?bool $authorized_recipient_for_natural_person;

    protected ?bool $authorized_recipient_for_legal_person;

    protected ?string $status;

    protected ?string $timestamp;

    protected ?string $type;

    protected ?string $identification_status;

    protected ?string $identification_checked_on;

    protected ?string $identification_comment;

    protected ?string $risk_assessment_date;

    protected ?string $risk_assessment_reason;

    protected ?string $risk_assessment;

    protected ?string $transparency_register_comment;

    protected ?string $transparency_register_checked_on;

    protected ?string $transparency_register;

    protected ?string $esto_id;

    protected ?InvoiceRecipients $invoice_recipients;

    protected ?CorrespondenceRecipient $correspondence_recipient;

    protected ?AccountHolderForBilling $account_holder_for_billing;

    protected ?Addressees $addressees;

    protected ?Marriages $marriages;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getId(): ?string {
        return $this->id ?? null;
    }

    public function getClientSince(): ?string {
        return $this->client_since ?? null;
    }

    public function getClientTo(): ?string {
        return $this->client_to ?? null;
    }

    public function getName(): ?string {
        return $this->name ?? null;
    }

    public function getDifferingName(): ?string {
        return $this->differing_name ?? null;
    }

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getConsultantNumber(): ?int {
        return $this->consultant_number ?? null;
    }

    public function getBusinessPartnerId(): ?int {
        return $this->business_partner_id ?? null;
    }

    public function getNote(): ?string {
        return $this->note ?? null;
    }

    public function getLegalPersonId(): ?string {
        return $this->legal_person_id ?? null;
    }

    public function getNaturalPersonId(): ?string {
        return $this->natural_person_id ?? null;
    }

    public function isAuthorizedRecipientForNaturalPerson(): bool {
        return $this->authorized_recipient_for_natural_person ?? false;
    }

    public function isAuthorizedRecipientForLegalPerson(): bool {
        return $this->authorized_recipient_for_legal_person ?? false;
    }

    public function getStatus(): ?string {
        return $this->status ?? null;
    }

    public function getTimestamp(): ?string {
        return $this->timestamp ?? null;
    }

    public function getType(): ?string {
        return $this->type ?? null;
    }

    public function getIdentificationStatus(): ?string {
        return $this->identification_status ?? null;
    }

    public function getIdentificationCheckedOn(): ?string {
        return $this->identification_checked_on ?? null;
    }

    public function getIdentificationComment(): ?string {
        return $this->identification_comment ?? null;
    }

    public function getRiskAssessmentDate(): ?string {
        return $this->risk_assessment_date ?? null;
    }

    public function getRiskAssessmentReason(): ?string {
        return $this->risk_assessment_reason ?? null;
    }

    public function getRiskAssessment(): ?string {
        return $this->risk_assessment ?? null;
    }

    public function getTransparencyRegisterComment(): ?string {
        return $this->transparency_register_comment ?? null;
    }

    public function getTransparencyRegisterCheckedOn(): ?string {
        return $this->transparency_register_checked_on ?? null;
    }

    public function getTransparencyRegister(): ?string {
        return $this->transparency_register ?? null;
    }

    public function getEstoId(): ?string {
        return $this->esto_id ?? null;
    }

    public function getInvoiceRecipients(): ?InvoiceRecipients {
        return $this->invoice_recipients ?? null;
    }

    public function getCorrespondenceRecipient(): ?CorrespondenceRecipient {
        return $this->correspondence_recipient ?? null;
    }

    public function getAccountHolderForBilling(): ?AccountHolderForBilling {
        return $this->account_holder_for_billing ?? null;
    }

    public function getAddressees(): ?Addressees {
        return $this->addressees ?? null;
    }

    public function getMarriages(): ?Marriages {
        return $this->marriages ?? null;
    }
}
