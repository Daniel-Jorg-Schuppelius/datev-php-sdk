<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentUpdate.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\Documents\Updates;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use CommonToolkit\Helper\Data\NumberHelper;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\DocumentManagement\CorrespondencePartners\CorrespondencePartnerGUID;
use Datev\Entities\DocumentManagement\Documents\Classes\DocumentClass;
use Datev\Entities\DocumentManagement\Documents\{DocumentID, ReceiptNumber};
use Datev\Entities\DocumentManagement\Documents\Domains\DocumentDomain;
use Datev\Entities\DocumentManagement\Documents\Folders\DocumentFolder;
use Datev\Entities\DocumentManagement\Documents\IndividualReferences\DocumentIndividualReference;
use Datev\Entities\DocumentManagement\Documents\States\DocumentState;
use Datev\Entities\DocumentManagement\Employees\Employee;
use Datev\Entities\DocumentManagement\Notes\Note;
use Datev\Entities\DocumentManagement\Orders\Order;
use Datev\Entities\DocumentManagement\Registers\Register;
use Datev\Entities\DocumentManagement\StructureItems\StructureItem;
use Datev\Entities\DocumentManagement\Users\User;
use Psr\Log\LoggerInterface;

/**
 * Body von PUT /documents/{id}: nur die änderbaren Felder, dazu revision_comment und ein
 * einzelnes structure_item, die Document nicht kennt.
 */
class DocumentUpdate extends NamedEntity implements IdentifiableNamedEntityInterface {
    /** Muster des Betrags in der Spec: ^\d{1,10}(,\d{1,2})?$ */
    protected const LIMITS = [
        'amount' => ['min' => 0, 'max' => 9999999999.99, 'scale' => 2],
    ];

    protected ?DocumentID $id;
    protected ?float $amount;
    protected ?string $application;
    protected ?DocumentClass $class;
    protected ?CorrespondencePartnerGUID $correspondence_partner_guid;
    protected ?int $correspondence_partner_firm_number;
    protected ?float $cost_quantity;
    protected ?DateTime $cost_date;
    protected ?string $cost_number1;
    protected ?string $cost_number2;
    protected ?DateTime $deletion_date;
    protected ?string $description;
    protected ?DocumentDomain $domain;
    protected ?Employee $employee;
    protected ?DocumentFolder $folder;
    protected ?string $individual_property1;
    protected ?string $individual_property2;
    protected ?string $individual_property3;
    protected ?string $individual_property4;
    protected ?float $individual_property5;
    protected ?float $individual_property6;
    protected ?bool $individual_property7;
    protected ?bool $individual_property8;
    protected ?DateTime $individual_property9;
    protected ?DateTime $individual_property10;
    protected ?DocumentIndividualReference $individual_reference1;
    protected ?DocumentIndividualReference $individual_reference2;
    protected ?string $keywords;
    protected ?int $month;
    protected ?string $more_years;
    protected ?Note $note;
    protected ?Order $order;
    protected ?int $priority;
    protected ?bool $read_only;
    protected ?DateTime $receipt_date;
    protected ?ReceiptNumber $receipt_number;
    protected ?bool $reference_file;
    protected ?Register $register;
    protected ?string $revision_comment;
    protected ?DocumentState $state;
    protected ?StructureItem $structure_item;
    protected ?User $user;
    protected ?int $year;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?DocumentID {
        return $this->id ?? null;
    }

    public function getAmount(): ?float {
        return $this->amount ?? null;
    }

    public function getApplication(): ?string {
        return $this->application ?? null;
    }

    public function getClass(): ?DocumentClass {
        return $this->class ?? null;
    }

    public function getCorrespondencePartnerGUID(): ?CorrespondencePartnerGUID {
        return $this->correspondence_partner_guid ?? null;
    }

    public function getCorrespondencePartnerFirmNumber(): ?int {
        return $this->correspondence_partner_firm_number ?? null;
    }

    public function getCostQuantity(): ?float {
        return $this->cost_quantity ?? null;
    }

    public function getCostDate(): ?DateTime {
        return $this->cost_date ?? null;
    }

    public function getCostNumber1(): ?string {
        return $this->cost_number1 ?? null;
    }

    public function getCostNumber2(): ?string {
        return $this->cost_number2 ?? null;
    }

    public function getDeletionDate(): ?DateTime {
        return $this->deletion_date ?? null;
    }

    public function getDescription(): ?string {
        return $this->description ?? null;
    }

    public function getDomain(): ?DocumentDomain {
        return $this->domain ?? null;
    }

    public function getEmployee(): ?Employee {
        return $this->employee ?? null;
    }

    public function getFolder(): ?DocumentFolder {
        return $this->folder ?? null;
    }

    public function getIndividualProperty1(): ?string {
        return $this->individual_property1 ?? null;
    }

    public function getIndividualProperty2(): ?string {
        return $this->individual_property2 ?? null;
    }

    public function getIndividualProperty3(): ?string {
        return $this->individual_property3 ?? null;
    }

    public function getIndividualProperty4(): ?string {
        return $this->individual_property4 ?? null;
    }

    public function getIndividualProperty5(): ?float {
        return $this->individual_property5 ?? null;
    }

    public function getIndividualProperty6(): ?float {
        return $this->individual_property6 ?? null;
    }

    public function getIndividualProperty7(): ?bool {
        return $this->individual_property7 ?? null;
    }

    public function getIndividualProperty8(): ?bool {
        return $this->individual_property8 ?? null;
    }

    public function getIndividualProperty9(): ?DateTime {
        return $this->individual_property9 ?? null;
    }

    public function getIndividualProperty10(): ?DateTime {
        return $this->individual_property10 ?? null;
    }

    public function getIndividualReference1(): ?DocumentIndividualReference {
        return $this->individual_reference1 ?? null;
    }

    public function getIndividualReference2(): ?DocumentIndividualReference {
        return $this->individual_reference2 ?? null;
    }

    public function getKeywords(): ?string {
        return $this->keywords ?? null;
    }

    public function getMonth(): ?int {
        return $this->month ?? null;
    }

    public function getMoreYears(): ?string {
        return $this->more_years ?? null;
    }

    public function getNote(): ?Note {
        return $this->note ?? null;
    }

    public function getOrder(): ?Order {
        return $this->order ?? null;
    }

    public function getPriority(): ?int {
        return $this->priority ?? null;
    }

    public function isReadOnly(): ?bool {
        return $this->read_only ?? null;
    }

    public function getReceiptDate(): ?DateTime {
        return $this->receipt_date ?? null;
    }

    public function getReceiptNumber(): ?ReceiptNumber {
        return $this->receipt_number ?? null;
    }

    public function isReferenceFile(): ?bool {
        return $this->reference_file ?? null;
    }

    public function getRegister(): ?Register {
        return $this->register ?? null;
    }

    public function getRevisionComment(): ?string {
        return $this->revision_comment ?? null;
    }

    public function getState(): ?DocumentState {
        return $this->state ?? null;
    }

    public function getStructureItem(): ?StructureItem {
        return $this->structure_item ?? null;
    }

    public function getUser(): ?User {
        return $this->user ?? null;
    }

    public function getYear(): ?int {
        return $this->year ?? null;
    }

    /**
     * Den Betrag schreibt die Spec als number, zeigt ihn aber wie DocumentCreate als Text mit
     * Komma ("150,95"); gesendet wird er wie beim Anlegen.
     *
     * @return array<array-key, mixed>
     */
    protected function getArray(bool $asStringValues = false, bool $dateAsStringValues = true, string $dateFormat = "Y-m-d\TH:i:s"): array {
        $result = parent::getArray($asStringValues, $dateAsStringValues, $dateFormat);
        if (isset($result['amount']) && is_numeric($result['amount'])) {
            $result['amount'] = NumberHelper::toGermanFormat($result['amount']);
        }

        return $result;
    }
}
