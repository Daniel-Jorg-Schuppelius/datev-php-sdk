<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Document.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\DocumentManagement\Documents;

use APIToolkit\Contracts\Interfaces\NamedEntityInterfaces\IdentifiableNamedEntityInterface;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\DocumentManagement\AcknowledgementUsers\AcknowledgementUsers;
use Datev\Entities\DocumentManagement\CorrespondencePartners\CorrespondencePartnerGUID;
use Datev\Entities\DocumentManagement\Documents\Classes\DocumentClass;
use Datev\Entities\DocumentManagement\Documents\Domains\DocumentDomain;
use Datev\Entities\DocumentManagement\Documents\Folders\DocumentFolder;
use Datev\Entities\DocumentManagement\Employees\Employee;
use Datev\Entities\DocumentManagement\IndividualProperties\IndividualProperties;
use Datev\Entities\DocumentManagement\IndividualReferences\IndividualReference;
use Datev\Entities\DocumentManagement\Notes\Note;
use Datev\Entities\DocumentManagement\Orders\Order;
use Datev\Entities\DocumentManagement\PropertyTemplates\PropertyTemplate;
use Datev\Entities\DocumentManagement\Registers\Register;
use Datev\Entities\DocumentManagement\SecureAreas\SecureArea;
use Datev\Entities\DocumentManagement\States\State;
use Datev\Entities\DocumentManagement\StructureItems\StructureItems;
use Datev\Entities\DocumentManagement\Users\User;
use Psr\Log\LoggerInterface;

class Document extends NamedEntity implements IdentifiableNamedEntityInterface {
    use MoneyAccessorTrait;

    /** Muster des Betrags in der Spec: ^\d{1,10}(,\d{1,2})?$ */
    protected const LIMITS = [
        'amount' => ['min' => 0, 'max' => 9999999999.99, 'scale' => 2],
    ];

    protected ?DocumentID $id;
    protected ?AcknowledgementUsers $acknowledge_by;
    protected ?float $amount;
    protected ?string $application;
    protected ?int $case_number;
    protected ?DateTime $change_date_time;
    protected ?bool $checked_out;
    protected ?DocumentClass $class;
    protected ?CorrespondencePartnerGUID $correspondence_partner_guid;
    protected ?int $correspondence_partner_firm_number;
    protected ?float $cost_quantity;
    protected ?DateTime $cost_date;
    protected ?string $cost_number1;
    protected ?string $cost_number2;
    protected ?DateTime $create_date_time;
    protected ?User $creation_user;
    protected ?DateTime $deletion_date;
    protected ?string $description;
    protected ?DocumentDomain $domain;
    protected ?Employee $employee;
    protected ?DateTime $export_date_time;
    protected ?string $extension;
    protected ?DocumentFolder $folder;
    protected ?bool $is_binder;
    protected ?bool $is_shared;
    protected ?DateTime $import_date_time;
    protected ?bool $inbox;
    protected ?DateTime $inbox_date;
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
    protected ?IndividualReference $individual_reference1;
    protected ?IndividualReference $individual_reference2;
    protected ?string $keywords;
    protected ?int $month;
    protected ?string $more_years;
    protected ?Note $note;
    protected ?int $number;
    protected ?Order $order;
    protected ?bool $outbox;
    protected ?DateTime $outbox_date;
    protected ?bool $outbox_parked;
    protected ?int $priority;
    protected ?PropertyTemplate $property_template;
    protected ?bool $read_only;
    protected ?DateTime $receipt_date;
    protected ?ReceiptNumber $receipt_number;
    protected ?bool $reference_file;
    protected ?Register $register;
    protected ?User $revision_user;
    protected ?SecureArea $secure_area;
    protected ?State $state;
    protected ?StructureItems $structure_items;
    protected ?User $user;
    protected ?int $year;
    protected ?string $checkout_computer;
    protected ?User $checkout_user;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?DocumentID {
        return $this->id ?? null;
    }

    public function getAcknowledgementUsers(): ?AcknowledgementUsers {
        return $this->acknowledge_by ?? null;
    }

    public function getAmount(): ?Money {
        return $this->toMoney($this->amount ?? null);
    }

    public function getApplication(): ?string {
        return $this->application ?? null;
    }

    public function getCaseNumber(): ?int {
        return $this->case_number ?? null;
    }

    public function getChangeDateTime(): ?DateTime {
        return $this->change_date_time ?? null;
    }

    public function isCheckedOut(): bool {
        return $this->checked_out ?? false;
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

    public function getCreateDateTime(): ?DateTime {
        return $this->create_date_time ?? null;
    }

    public function getCreationUser(): ?User {
        return $this->creation_user ?? null;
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

    public function getExportDateTime(): ?DateTime {
        return $this->export_date_time ?? null;
    }

    public function getExtension(): ?string {
        return $this->extension ?? null;
    }

    public function getFolder(): ?DocumentFolder {
        return $this->folder ?? null;
    }

    public function isBinder(): bool {
        return $this->is_binder ?? false;
    }

    public function isShared(): bool {
        return $this->is_shared ?? false;
    }

    public function getImportDateTime(): ?DateTime {
        return $this->import_date_time ?? null;
    }

    public function isInbox(): bool {
        return $this->inbox ?? false;
    }

    public function getInboxDate(): ?DateTime {
        return $this->inbox_date ?? null;
    }

    /**
     * @deprecated Ein Dokument führt keine Liste; die Werte stehen in getIndividualProperty1() bis getIndividualProperty10().
     */
    public function getIndividualProperties(): ?IndividualProperties {
        return null;
    }

    public function getIndividualReference1(): ?IndividualReference {
        return $this->individual_reference1 ?? null;
    }

    public function getIndividualReference2(): ?IndividualReference {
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

    public function getNumber(): ?int {
        return $this->number ?? null;
    }

    public function getOrder(): ?Order {
        return $this->order ?? null;
    }

    public function isOutbox(): bool {
        return $this->outbox ?? false;
    }

    public function getOutboxDate(): ?DateTime {
        return $this->outbox_date ?? null;
    }

    public function isOutboxParked(): bool {
        return $this->outbox_parked ?? false;
    }

    public function getPriority(): ?int {
        return $this->priority ?? null;
    }

    public function getPropertyTemplate(): ?PropertyTemplate {
        return $this->property_template ?? null;
    }

    public function isReadOnly(): bool {
        return $this->read_only ?? false;
    }

    public function getReceiptDate(): ?DateTime {
        return $this->receipt_date ?? null;
    }

    public function getReceiptNumber(): ?ReceiptNumber {
        return $this->receipt_number ?? null;
    }

    public function isReferenceFile(): bool {
        return $this->reference_file ?? false;
    }

    public function getRegister(): ?Register {
        return $this->register ?? null;
    }

    public function getRevisionUser(): ?User {
        return $this->revision_user ?? null;
    }

    public function getSecureArea(): ?SecureArea {
        return $this->secure_area ?? null;
    }

    public function getState(): ?State {
        return $this->state ?? null;
    }

    public function getStructureItems(): ?StructureItems {
        return $this->structure_items ?? null;
    }

    public function getUser(): ?User {
        return $this->user ?? null;
    }

    public function getYear(): ?int {
        return $this->year ?? null;
    }

    /**
     * @return array<array-key, mixed>
     */
    protected function getArray(bool $asStringValues = false, bool $dateAsStringValues = true, string $dateFormat = "Y-m-d\TH:i:s"): array {
        return parent::getArray($asStringValues, $dateAsStringValues, $dateFormat);
    }

    /**
     * outbox_date ist als einziges Datumsfeld des Dokuments ein Tag ohne Uhrzeit.
     *
     * @param array<string, mixed> $property
     * @return array<string, mixed>
     */
    protected function makeArray(string $key, array $property, bool $asStringValues, bool $dateAsStringValues, string $dateFormat): array {
        return parent::makeArray($key, $property, $asStringValues, $dateAsStringValues, $key === 'outbox_date' ? 'Y-m-d' : $dateFormat);
    }

    public function getCheckoutComputer(): ?string {
        return $this->checkout_computer ?? null;
    }

    public function getCheckoutUser(): ?User {
        return $this->checkout_user ?? null;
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
}
