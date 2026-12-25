<?php
/*
 * Created on   : Sat Jan 11 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountableEmployeesTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\AccountableEmployeesEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\Employees\Accountable\{AccountableEmployee, AccountableEmployees};
use Tests\Contracts\EndpointTest;

class AccountableEmployeesTest extends EndpointTest {
    protected ?AccountableEmployeesEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): AccountableEmployeesEndpoint {
        return new AccountableEmployeesEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_json_serialize(): void {
        $data = [
            'id' => '12345',
            'first_name' => 'Max',
            'last_name' => 'Mustermann',
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);

        $employee = AccountableEmployee::fromJson($json);
        $this->assertInstanceOf(AccountableEmployee::class, $employee);
    }

    public function test_json_serialize_collection(): void {
        $data = [
            ['id' => '12345', 'first_name' => 'Max', 'last_name' => 'Mustermann'],
            ['id' => '12346', 'first_name' => 'Erika', 'last_name' => 'Musterfrau'],
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);

        $employees = AccountableEmployees::fromJson($json);
        $this->assertInstanceOf(AccountableEmployees::class, $employees);
        $this->assertCount(2, $employees->getValues());
    }

    public function test_get_accountable_employees(): void {
        $this->endpoint = $this->createEndpoint();
        $employees = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        $this->assertNotNull($employees);
    }
}
