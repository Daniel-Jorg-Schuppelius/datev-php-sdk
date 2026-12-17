<?php
/*
 * Created on   : Sat Dec 27 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MonthlyValueTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities\OrderManagement;

use Datev\Entities\OrderManagement\MonthlyValues\{MonthlyValue, MonthlyValues};
use Tests\Contracts\EntityTest;

class MonthlyValueTest extends EntityTest {
    public function test_create_monthly_value(): void {
        $data = [
            "id" => "test-id",
            "order_id" => 2024001,
            "creation_year" => 2024,
            "order_number" => 1,
            "order_name" => "Jahresabschluss 2024",
            "ordertype" => "FIBU",
            "year" => 2024,
            "month" => 6,
            "total_hours" => 120.5,
            "total_costs" => 15000.00,
            "total_turnover" => 18000.00,
        ];

        $monthlyValue = new MonthlyValue($data);

        $this->assertInstanceOf(MonthlyValue::class, $monthlyValue);
        $this->assertEquals(2024001, $monthlyValue->getOrderId());
        $this->assertEquals(2024, $monthlyValue->getCreationYear());
        $this->assertEquals(6, $monthlyValue->getMonth());
    }

    public function test_sales_values_keep_their_api_keys(): void {
        $data = [
            "order_id" => 2024001,
            "time_costs" => 800.0,
            "time_costs (sales_value)" => 1200.0,
            "expenses_costs_not_invoiced (sales_value)" => 35.5,
        ];

        $monthlyValue = new MonthlyValue((object) $data);

        $this->assertSame('1200.00', $monthlyValue->getTimeCostsSalesValue()?->getAmount());
        $this->assertSame('35.50', $monthlyValue->getExpensesCostsNotInvoicedSalesValue()?->getAmount());
        $this->assertNull($monthlyValue->getMaterialCostsSalesValue());
        $this->assertSame($data, $monthlyValue->toArray());
    }

    public function test_create_monthly_values(): void {
        $data = [
            "content" => [
                [
                    "id" => "test-id-1",
                    "order_id" => 2024001,
                    "month" => 6,
                ],
                [
                    "id" => "test-id-2",
                    "order_id" => 2024002,
                    "month" => 7,
                ],
            ],
        ];

        $monthlyValues = new MonthlyValues($data);

        $this->assertInstanceOf(MonthlyValues::class, $monthlyValues);
        $this->assertCount(2, $monthlyValues);
    }
}
