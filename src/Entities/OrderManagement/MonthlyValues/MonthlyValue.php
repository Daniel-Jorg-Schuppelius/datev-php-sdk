<?php
/*
 * Created on   : Sun Jan 12 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MonthlyValue.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Entities\OrderManagement\MonthlyValues;

use APIToolkit\Entities\GUID;
use APIToolkit\Traits\MoneyAccessorTrait;
use CommonToolkit\ValueObjects\Money;
use Datev\Contracts\Abstracts\NamedEntity;
use Psr\Log\LoggerInterface;

class MonthlyValue extends NamedEntity {
    use MoneyAccessorTrait;

    protected ?MonthlyValueID $id;
    protected ?int $order_id;
    protected ?int $creation_year;
    protected ?int $order_number;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?string $order_name;
    protected ?string $ordertype;
    protected ?string $ordertype_group;
    protected ?int $year;
    protected ?int $month;
    protected ?GUID $client_id;
    protected ?GUID $organization_id;
    protected ?GUID $establishment_id;
    protected ?GUID $functional_area_id;
    protected ?bool $isinternal;
    protected ?float $total_hours;
    protected ?float $total_hours_not_invoiced;
    protected ?float $time_costs;
    protected ?float $time_costs_not_invoiced;
    protected ?float $material_costs;
    protected ?float $material_costs_not_invoiced;
    protected ?float $expenses_costs;
    protected ?float $expenses_costs_not_invoiced;
    protected ?float $time_costs_sales_value;
    protected ?float $time_costs_not_invoiced_sales_value;
    protected ?float $material_costs_sales_value;
    protected ?float $material_costs_not_invoiced_sales_value;
    protected ?float $expenses_costs_sales_value;
    protected ?float $expenses_costs_not_invoiced_sales_value;
    protected ?float $external_costs;
    protected ?float $external_costs_not_invoiced;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $total_costs;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $total_costs_not_invoiced;
    protected ?float $total_turnover;
    protected ?float $fees;
    protected ?float $expenses;
    protected ?float $credit_fees;
    protected ?float $credit_expenses;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $credit_amount;
    protected ?float $on_account_fees_offset;
    protected ?float $on_account_expenses_offset;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $on_account_amount_offset;
    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    protected ?float $contribution_margin;
    protected ?int $assessment_year;
    protected ?int $fiscal_year;
    protected ?string $cost_center;
    protected ?int $calculated_cost_rate_id;
    protected ?float $advance;
    protected ?float $advance_received;
    protected ?float $advance_offset;

    /**
     * @param array<string, mixed>|object|null $data
     */
    public function __construct($data = null, ?LoggerInterface $logger = null) {
        parent::__construct($data, $logger);
    }

    public function getID(): ?MonthlyValueID {
        return $this->id ?? null;
    }

    public function getOrderId(): ?int {
        return $this->order_id ?? null;
    }

    public function getCreationYear(): ?int {
        return $this->creation_year ?? null;
    }

    public function getOrderNumber(): ?int {
        return $this->order_number ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getOrderName(): ?string {
        return $this->order_name ?? null;
    }

    public function getOrdertype(): ?string {
        return $this->ordertype ?? null;
    }

    public function getOrdertypeGroup(): ?string {
        return $this->ordertype_group ?? null;
    }

    public function getYear(): ?int {
        return $this->year ?? null;
    }

    public function getMonth(): ?int {
        return $this->month ?? null;
    }

    public function getClientId(): ?GUID {
        return $this->client_id ?? null;
    }

    public function getOrganizationId(): ?GUID {
        return $this->organization_id ?? null;
    }

    public function getEstablishmentId(): ?GUID {
        return $this->establishment_id ?? null;
    }

    public function getFunctionalAreaId(): ?GUID {
        return $this->functional_area_id ?? null;
    }

    public function isInternal(): ?bool {
        return $this->isinternal ?? null;
    }

    public function getTotalHours(): ?float {
        return $this->total_hours ?? null;
    }

    public function getTotalHoursNotInvoiced(): ?Money {
        return $this->toMoney($this->total_hours_not_invoiced ?? null);
    }

    public function getTimeCosts(): ?Money {
        return $this->toMoney($this->time_costs ?? null);
    }

    public function getTimeCostsNotInvoiced(): ?Money {
        return $this->toMoney($this->time_costs_not_invoiced ?? null);
    }

    public function getMaterialCosts(): ?Money {
        return $this->toMoney($this->material_costs ?? null);
    }

    public function getMaterialCostsNotInvoiced(): ?Money {
        return $this->toMoney($this->material_costs_not_invoiced ?? null);
    }

    public function getExpensesCosts(): ?Money {
        return $this->toMoney($this->expenses_costs ?? null);
    }

    public function getExpensesCostsNotInvoiced(): ?Money {
        return $this->toMoney($this->expenses_costs_not_invoiced ?? null);
    }

    public function getExternalCosts(): ?Money {
        return $this->toMoney($this->external_costs ?? null);
    }

    public function getExternalCostsNotInvoiced(): ?Money {
        return $this->toMoney($this->external_costs_not_invoiced ?? null);
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getTotalCosts(): ?Money {
        return $this->toMoney($this->total_costs ?? null);
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getTotalCostsNotInvoiced(): ?Money {
        return $this->toMoney($this->total_costs_not_invoiced ?? null);
    }

    public function getTotalTurnover(): ?Money {
        return $this->toMoney($this->total_turnover ?? null);
    }

    public function getFees(): ?Money {
        return $this->toMoney($this->fees ?? null);
    }

    public function getExpenses(): ?float {
        return $this->expenses ?? null;
    }

    public function getCreditFees(): ?Money {
        return $this->toMoney($this->credit_fees ?? null);
    }

    public function getCreditExpenses(): ?float {
        return $this->credit_expenses ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getCreditAmount(): ?Money {
        return $this->toMoney($this->credit_amount ?? null);
    }

    public function getOnAccountFeesOffset(): ?Money {
        return $this->toMoney($this->on_account_fees_offset ?? null);
    }

    public function getOnAccountExpensesOffset(): ?float {
        return $this->on_account_expenses_offset ?? null;
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getOnAccountAmountOffset(): ?Money {
        return $this->toMoney($this->on_account_amount_offset ?? null);
    }

    /** @deprecated Im Schema der OpenAPI-Spec nicht enthalten. */
    public function getContributionMargin(): ?Money {
        return $this->toMoney($this->contribution_margin ?? null);
    }

    public function getAssessmentYear(): ?int {
        return $this->assessment_year ?? null;
    }

    public function getFiscalYear(): ?int {
        return $this->fiscal_year ?? null;
    }

    public function getCostCenter(): ?string {
        return $this->cost_center ?? null;
    }

    public function getCalculatedCostRateId(): ?int {
        return $this->calculated_cost_rate_id ?? null;
    }

    public function getAdvance(): ?float {
        return $this->advance ?? null;
    }

    public function getAdvanceReceived(): ?float {
        return $this->advance_received ?? null;
    }

    public function getAdvanceOffset(): ?float {
        return $this->advance_offset ?? null;
    }

    public function getTimeCostsSalesValue(): ?Money {
        return $this->toMoney($this->time_costs_sales_value ?? null);
    }

    public function getTimeCostsNotInvoicedSalesValue(): ?Money {
        return $this->toMoney($this->time_costs_not_invoiced_sales_value ?? null);
    }

    public function getMaterialCostsSalesValue(): ?Money {
        return $this->toMoney($this->material_costs_sales_value ?? null);
    }

    public function getMaterialCostsNotInvoicedSalesValue(): ?Money {
        return $this->toMoney($this->material_costs_not_invoiced_sales_value ?? null);
    }

    public function getExpensesCostsSalesValue(): ?Money {
        return $this->toMoney($this->expenses_costs_sales_value ?? null);
    }

    public function getExpensesCostsNotInvoicedSalesValue(): ?Money {
        return $this->toMoney($this->expenses_costs_not_invoiced_sales_value ?? null);
    }

    /**
     * Werte zum Kostensatz „Verkaufswert“ stehen in der API unter "… (sales_value)".
     */
    public static function apiKeyAliases(): array {
        return [
            'time_costs (sales_value)' => 'time_costs_sales_value',
            'time_costs_not_invoiced (sales_value)' => 'time_costs_not_invoiced_sales_value',
            'material_costs (sales_value)' => 'material_costs_sales_value',
            'material_costs_not_invoiced (sales_value)' => 'material_costs_not_invoiced_sales_value',
            'expenses_costs (sales_value)' => 'expenses_costs_sales_value',
            'expenses_costs_not_invoiced (sales_value)' => 'expenses_costs_not_invoiced_sales_value',
        ];
    }
}
