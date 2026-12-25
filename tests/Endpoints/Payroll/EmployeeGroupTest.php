<?php
/*
 * Created on   : Sat Jan 11 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmployeeGroupTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\EmployeeGroupEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\Employees\Groups\{EmployeeGroup, EmployeeGroups};
use Tests\Contracts\EndpointTest;

class EmployeeGroupTest extends EndpointTest {
    protected ?EmployeeGroupEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): EmployeeGroupEndpoint {
        return new EmployeeGroupEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_json_serialize(): void {
        $data = [
            'id' => 'EG001',
            'name' => 'Mitarbeitergruppe Vollzeit',
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);

        $group = EmployeeGroup::fromJson($json);
        $this->assertInstanceOf(EmployeeGroup::class, $group);
    }

    public function test_json_serialize_collection(): void {
        $data = [
            ['id' => 'EG001', 'name' => 'Vollzeit'],
            ['id' => 'EG002', 'name' => 'Teilzeit'],
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);

        $groups = EmployeeGroups::fromJson($json);
        $this->assertInstanceOf(EmployeeGroups::class, $groups);
        $this->assertCount(2, $groups->getValues());
    }

    public function test_get_employee_groups(): void {
        $this->endpoint = $this->createEndpoint();
        $groups = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        $this->assertNotNull($groups);
    }
}
