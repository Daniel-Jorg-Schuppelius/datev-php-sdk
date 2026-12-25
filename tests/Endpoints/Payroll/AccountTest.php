<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

namespace Tests\Endpoints\Payroll;

use Datev\API\Desktop\Endpoints\Payroll\AccountEndpoint;
use Datev\Entities\Common\Clients\ClientID;
use Tests\Contracts\EndpointTest;

class AccountTest extends EndpointTest {
    protected ?AccountEndpoint $endpoint = null;
    protected string $mockDomain = 'payroll';

    protected function createEndpoint(): AccountEndpoint {
        return new AccountEndpoint($this->client, self::getLogger(), new ClientID('11111111-2222-4333-8444-555555555555'));
    }

    public function test_get_account(): void {
        $this->endpoint = $this->createEndpoint();
        $accounts = $this->endpoint->search(["reference-date" => "2021-01-01"]);

        if ($this->isUsingMock()) {
            $this->assertNotNull($accounts);
        } else {
            $this->assertNotNull($accounts);
        }
    }
}
