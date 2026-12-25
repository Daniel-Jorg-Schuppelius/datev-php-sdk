<?php
/*
 * Created on   : Sat Jan 11 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : VocationalTrainingsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\VocationalTrainingsEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\VocationalTrainings\{VocationalTraining, VocationalTrainings};
use Tests\Contracts\EndpointTest;

class VocationalTrainingsTest extends EndpointTest {
    protected ?VocationalTrainingsEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): VocationalTrainingsEndpoint {
        return new VocationalTrainingsEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_json_serialize(): void {
        $data = [
            'id' => '12345',
            'training_type' => 'Ausbildung',
            'start_date' => '2024-01-01',
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);

        $training = VocationalTraining::fromJson($json);
        $this->assertInstanceOf(VocationalTraining::class, $training);
    }

    public function test_json_serialize_collection(): void {
        $data = [
            ['id' => '12345', 'training_type' => 'Ausbildung'],
            ['id' => '12346', 'training_type' => 'Weiterbildung'],
        ];

        $json = json_encode($data);
        $this->assertNotFalse($json);

        $trainings = VocationalTrainings::fromJson($json);
        $this->assertInstanceOf(VocationalTrainings::class, $trainings);
        $this->assertCount(2, $trainings->getValues());
    }

    public function test_get_vocational_trainings(): void {
        $this->endpoint = $this->createEndpoint();
        $trainings = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        $this->assertNotNull($trainings);
    }
}
