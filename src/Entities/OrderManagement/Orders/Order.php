<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : Order.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\OrderManagement\Orders;

use APIToolkit\Entities\GUID;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use DateTime;
use Datev\Contracts\Abstracts\NamedEntity;
use Datev\Entities\OrderManagement\Suborders\Suborders;
use Psr\Log\LoggerInterface;

class Order extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?OrderID $order_id;
    protected ?int $creation_year;
    protected ?int $order_number;
    protected ?string $order_name;
    protected ?string $ordertype;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $ordertype_name;
    protected ?string $ordertype_group;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $ordertype_group_name;
    protected ?GUID $client_id;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $client_name;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $client_number;
    protected ?GUID $organization_id;
    protected ?GUID $establishment_id;
    protected ?string $functional_area_id;
    protected ?string $completion_status;
    protected ?string $billing_status;
    protected ?bool $isinternal;
    protected ?int $assessment_year;
    protected ?int $fiscal_year;
    protected ?string $file_number;
    protected ?DateTime $planned_start;
    protected ?DateTime $planned_end;
    protected ?float $planned_turnover;
    protected ?float $planned_hours_time_units;
    protected ?float $planned_time_costs;
    protected ?float $planned_expenses_costs;
    protected ?float $planned_material_costs;
    protected ?float $planned_external_costs;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $total_hours;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $total_hours_not_invoiced;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $time_costs;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $material_costs;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $expenses_costs;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $external_costs;
    protected ?GUID $order_responsible1_id;
    protected ?GUID $order_responsible2_id;
    protected ?GUID $order_partner_id;
    protected ?int $id;
    protected ?int $creation_year_predecessor;
    protected ?int $order_number_predecessor;
    protected ?int $creation_year_successor;
    protected ?int $order_number_successor;
    protected ?string $cost_center;
    protected ?string $cost_center_name;
    protected ?string $client_responsible_id;
    protected ?string $file_id;
    protected ?DateTime $date_completion_status;
    protected ?DateTime $date_billing_status;
    protected ?DateTime $completion_date;
    protected ?DateTime $interruption_date;
    protected ?DateTime $resume_date;
    protected ?string $order_structure;
    protected ?DateTime $min_planned_start;
    protected ?DateTime $max_planned_end;
    protected ?float $planned_hours;
    protected ?bool $automatic_fee_active;
    protected ?float $automatic_fee_level;
    protected ?string $invoice_type;
    protected ?Suborders $suborders;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?OrderID {
        return $this->order_id ?? null;
    }

    /**
     * Kennung des Datensatzes (Feld id); den Auftrag bezeichnet getID() (Feld order_id).
     */
    public function getDatasetId(): ?int {
        return $this->id ?? null;
    }

    public function getCreationYear(): ?int {
        return $this->creation_year ?? null;
    }

    public function getOrderNumber(): ?int {
        return $this->order_number ?? null;
    }

    public function getOrderName(): ?string {
        return $this->order_name ?? null;
    }

    public function getOrderType(): ?string {
        return $this->ordertype ?? null;
    }

    public function getClientID(): ?GUID {
        return $this->client_id ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getClientName(): ?string {
        return $this->client_name ?? null;
    }

    public function getCompletionStatus(): ?string {
        return $this->completion_status ?? null;
    }

    public function getBillingStatus(): ?string {
        return $this->billing_status ?? null;
    }

    public function isInternal(): ?bool {
        return $this->isinternal ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getTotalHours(): ?float {
        return $this->total_hours ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getTimeCosts(): ?Money {
        return $this->toMoney($this->time_costs ?? null);
    }

    public function getCreationYearPredecessor(): ?int {
        return $this->creation_year_predecessor ?? null;
    }

    public function getOrderNumberPredecessor(): ?int {
        return $this->order_number_predecessor ?? null;
    }

    public function getCreationYearSuccessor(): ?int {
        return $this->creation_year_successor ?? null;
    }

    public function getOrderNumberSuccessor(): ?int {
        return $this->order_number_successor ?? null;
    }

    public function getCostCenter(): ?string {
        return $this->cost_center ?? null;
    }

    public function getCostCenterName(): ?string {
        return $this->cost_center_name ?? null;
    }

    public function getClientResponsibleId(): ?string {
        return $this->client_responsible_id ?? null;
    }

    public function getFileId(): ?string {
        return $this->file_id ?? null;
    }

    public function getDateCompletionStatus(): ?DateTime {
        return $this->date_completion_status ?? null;
    }

    public function getDateBillingStatus(): ?DateTime {
        return $this->date_billing_status ?? null;
    }

    public function getCompletionDate(): ?DateTime {
        return $this->completion_date ?? null;
    }

    public function getInterruptionDate(): ?DateTime {
        return $this->interruption_date ?? null;
    }

    public function getResumeDate(): ?DateTime {
        return $this->resume_date ?? null;
    }

    public function getOrderStructure(): ?string {
        return $this->order_structure ?? null;
    }

    public function getMinPlannedStart(): ?DateTime {
        return $this->min_planned_start ?? null;
    }

    public function getMaxPlannedEnd(): ?DateTime {
        return $this->max_planned_end ?? null;
    }

    public function getPlannedHours(): ?float {
        return $this->planned_hours ?? null;
    }

    public function isAutomaticFeeActive(): ?bool {
        return $this->automatic_fee_active ?? null;
    }

    public function getAutomaticFeeLevel(): ?float {
        return $this->automatic_fee_level ?? null;
    }

    public function getInvoiceType(): ?string {
        return $this->invoice_type ?? null;
    }

    public function getSuborders(): ?Suborders {
        return $this->suborders ?? null;
    }

    public function getOrdertypeGroup(): ?string {
        return $this->ordertype_group ?? null;
    }

    public function getOrganizationId(): ?GUID {
        return $this->organization_id ?? null;
    }

    public function getEstablishmentId(): ?GUID {
        return $this->establishment_id ?? null;
    }

    public function getFunctionalAreaId(): ?string {
        return $this->functional_area_id ?? null;
    }

    public function getAssessmentYear(): ?int {
        return $this->assessment_year ?? null;
    }

    public function getFiscalYear(): ?int {
        return $this->fiscal_year ?? null;
    }

    public function getFileNumber(): ?string {
        return $this->file_number ?? null;
    }

    public function getPlannedStart(): ?DateTime {
        return $this->planned_start ?? null;
    }

    public function getPlannedEnd(): ?DateTime {
        return $this->planned_end ?? null;
    }

    public function getPlannedTurnover(): ?Money {
        return $this->toMoney($this->planned_turnover ?? null);
    }

    public function getPlannedHoursTimeUnits(): ?float {
        return $this->planned_hours_time_units ?? null;
    }

    public function getPlannedTimeCosts(): ?Money {
        return $this->toMoney($this->planned_time_costs ?? null);
    }

    public function getPlannedExpensesCosts(): ?Money {
        return $this->toMoney($this->planned_expenses_costs ?? null);
    }

    public function getPlannedMaterialCosts(): ?Money {
        return $this->toMoney($this->planned_material_costs ?? null);
    }

    public function getPlannedExternalCosts(): ?Money {
        return $this->toMoney($this->planned_external_costs ?? null);
    }

    public function getOrderResponsible1Id(): ?GUID {
        return $this->order_responsible1_id ?? null;
    }

    public function getOrderResponsible2Id(): ?GUID {
        return $this->order_responsible2_id ?? null;
    }

    public function getOrderPartnerId(): ?GUID {
        return $this->order_partner_id ?? null;
    }
}
