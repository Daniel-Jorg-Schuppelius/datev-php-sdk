<?php
/*
 * Created on   : Sat Jan 11 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MonthRecordsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\MonthRecordsEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\MonthlyRecords\{MonthlyRecord, MonthlyRecords};
use Tests\Contracts\EndpointTest;

class MonthRecordsTest extends EndpointTest {
    protected ?MonthRecordsEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): MonthRecordsEndpoint {
        return new MonthRecordsEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_json_serialize(): void {
        $data = [
            'id' => '12345',
            'month' => 1,
            'year' => 2025,
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);
        $record = MonthlyRecord::fromJson($json);
        $this->assertInstanceOf(MonthlyRecord::class, $record);
    }

    public function test_json_serialize_collection(): void {
        $data = [
            ['id' => '12345', 'month' => 1],
            ['id' => '12346', 'month' => 2],
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);
        $records = MonthlyRecords::fromJson($json);
        $this->assertInstanceOf(MonthlyRecords::class, $records);
        $this->assertCount(2, $records->getValues());
    }

    public function test_get_month_records(): void {
        $this->endpoint = $this->createEndpoint();
        $records = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        $this->assertNotNull($records);
    }
}
