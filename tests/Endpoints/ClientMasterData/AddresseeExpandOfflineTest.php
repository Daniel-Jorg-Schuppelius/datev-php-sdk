<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AddresseeExpandOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\ClientMasterData;

use APIToolkit\Entities\ID;
use Datev\API\Desktop\Endpoints\ClientMasterData\AddresseesEndpoint;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class AddresseeExpandOfflineTest extends TestCase {
    private const ID = '11111111-2222-3333-4444-555555555555';

    public function test_get_passes_select_and_expand(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', '/datev/api/master-data/v1/addressees/' . self::ID, 200, ['id' => self::ID]);

        (new AddresseesEndpoint($mock))->get(new ID(self::ID), 'id,addresses', '*');

        $uri = $mock->getRecordedRequests()[0]['uri'];
        parse_str((string) parse_url($uri, PHP_URL_QUERY), $query);
        $this->assertSame(['select' => 'id,addresses', 'expand' => '*'], $query);
    }

    public function test_get_without_options_sends_no_query(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', '/datev/api/master-data/v1/addressees/' . self::ID, 200, ['id' => self::ID]);

        (new AddresseesEndpoint($mock))->get(new ID(self::ID));

        $this->assertSame('/datev/api/master-data/v1/addressees/' . self::ID, $mock->getRecordedRequests()[0]['uri']);
    }
}
