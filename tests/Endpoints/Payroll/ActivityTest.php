<?php
/*
 * Created on   : Sat Jan 11 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ActivityTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\ActivityEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\Activities\{Activities, Activity};
use Tests\Contracts\EndpointTest;

class ActivityTest extends EndpointTest {
    protected ?ActivityEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): ActivityEndpoint {
        return new ActivityEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_json_serialize(): void {
        $data = [
            'id' => '12345',
            'activity_type' => 'Vollzeit',
            'employee_type' => 'Angestellter',
            'job_title' => 'Softwareentwickler',
            'weekly_working_hours' => 40.0,
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);
        $activity = Activity::fromJson($json);
        $this->assertInstanceOf(Activity::class, $activity);
    }

    public function test_json_serialize_collection(): void {
        $data = [
            ['id' => '12345', 'activity_type' => 'Vollzeit'],
            ['id' => '12346', 'activity_type' => 'Teilzeit'],
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);
        $activities = Activities::fromJson($json);
        $this->assertInstanceOf(Activities::class, $activities);
        $this->assertCount(2, $activities->getValues());
    }

    public function test_get_activities(): void {
        $this->endpoint = $this->createEndpoint();
        $activities = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        $this->assertNotNull($activities);
    }
}
