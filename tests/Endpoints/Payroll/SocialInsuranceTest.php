<?php
/*
 * Created on   : Sat Jan 11 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SocialInsuranceTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\SocialInsuranceEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Datev\Entities\Payroll\Insurances\Social\{SocialInsurance, SocialInsurances};
use Tests\Contracts\EndpointTest;

class SocialInsuranceTest extends EndpointTest {
    protected ?SocialInsuranceEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): SocialInsuranceEndpoint {
        return new SocialInsuranceEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_json_serialize(): void {
        $data = [
            'id' => '12345',
            'insurance_number' => '12345678A',
            'insurance_type' => 'Gesetzlich',
        ];

        $insurance = SocialInsurance::fromJson(json_encode($data, JSON_THROW_ON_ERROR));
        $this->assertInstanceOf(SocialInsurance::class, $insurance);
    }

    public function test_json_serialize_collection(): void {
        $data = [
            ['id' => '12345', 'insurance_number' => '12345678A'],
            ['id' => '12346', 'insurance_number' => '12345679B'],
        ];

        $insurances = SocialInsurances::fromJson(json_encode($data, JSON_THROW_ON_ERROR));
        $this->assertInstanceOf(SocialInsurances::class, $insurances);
        $this->assertCount(2, $insurances->getValues());
    }

    public function test_get_social_insurances(): void {
        $this->endpoint = $this->createEndpoint();
        $insurances = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        $this->assertNotNull($insurances);
    }
}
