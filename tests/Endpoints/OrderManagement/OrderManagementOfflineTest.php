<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : OrderManagementOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\OrderManagement;

use Closure;
use Datev\API\Desktop\Endpoints\OrderManagement\{CostItemsEndpoint, EmployeeCapacitiesEndpoint, ExpensePostingsEndpoint, FeesEndpoint, MonthlyValuesEndpoint};
use Datev\Entities\OrderManagement\ExpensePostings\ExpensePosting;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class OrderManagementOfflineTest extends TestCase {
    private const BASE = '/datev/api/order-management/v1';

    public function test_monthly_values_of_one_order(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', self::BASE . '/orders/1056/monthlyvalues', 200, [['order_id' => 1056, 'year' => 2026, 'month' => 3]]);

        $values = (new MonthlyValuesEndpoint($mock))->getForOrder(1056, ['costrate' => 2, 'select' => 'order_id,month']);

        $this->assertNotNull($values);
        $this->assertCount(1, $values->getValues());
        $this->assertSame(self::BASE . '/orders/1056/monthlyvalues?costrate=2&select=order_id%2Cmonth', $mock->getRecordedRequests()[0]['uri']);
    }

    public function test_expense_posting_create_sends_query_parameters_and_posts_once(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/orders/1056/suborders/1/expensepostings', 201, ''); // laut Spec ohne Body

        $created = (new ExpensePostingsEndpoint($mock))->create(1056, 1, new ExpensePosting(['id' => '1']), ['automaticintegration' => true, 'deletemassdataonfailure' => false]);

        $request = $mock->getRecordedRequests()[0];
        $this->assertTrue($created);
        $this->assertSame(self::BASE . '/orders/1056/suborders/1/expensepostings?automaticintegration=true&deletemassdataonfailure=false', $request['uri']);
        $this->assertFalse($request['options']['retry_non_idempotent']);
    }

    public function test_cost_items_of_all_orders(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', self::BASE . '/orders/costitems', 200, [['order_id' => 1056], ['order_id' => 1057]]);

        $items = (new CostItemsEndpoint($mock))->search(['top' => 2]);

        $this->assertNotNull($items);
        $this->assertCount(2, $items->getValues());
        $this->assertSame(self::BASE . '/orders/costitems?top=2', $mock->getRecordedRequests()[0]['uri']);
    }

    /**
     * @return array<string, array{string, Closure(MockClient, bool): mixed}>
     */
    public static function forceOrderLists(): array {
        return [
            'cost items' => ['/orders/costitems', fn (MockClient $m, bool $force) => (new CostItemsEndpoint($m))->search(['forceorder' => $force])],
            'expense postings' => ['/orders/expensepostings', fn (MockClient $m, bool $force) => (new ExpensePostingsEndpoint($m))->search(['forceorder' => $force])],
            'employee capacities' => ['/employeecapacities', fn (MockClient $m, bool $force) => (new EmployeeCapacitiesEndpoint($m))->search(['forceorder' => $force])],
            'fees' => ['/fees', fn (MockClient $m, bool $force) => (new FeesEndpoint($m))->search(['forceorder' => $force])],
        ];
    }

    /**
     * @param Closure(MockClient, bool): mixed $call
     */
    #[DataProvider('forceOrderLists')]
    public function test_forceorder_goes_out_as_true_and_false(string $path, Closure $call): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', self::BASE . $path, 200, []);

        $call($mock, true);
        $call($mock, false);

        [$on, $off] = $mock->getRecordedRequests();
        $this->assertSame(self::BASE . $path . '?forceorder=true', $on['uri']);
        $this->assertSame(self::BASE . $path . '?forceorder=false', $off['uri']);
    }
}
