<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MasterDataWritesOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\ClientMasterData;

use APIToolkit\Entities\ID;
use Closure;
use Datev\API\Desktop\Endpoints\ClientMasterData\{AddresseesEndpoint, ClientCategoriesEndpoint, ClientCategoryTypesEndpoint, ClientGroupTypesEndpoint, ClientGroupsEndpoint, ClientsEndpoint, EmployeesEndpoint, ResponsibilitiesEndpoint};
use Datev\Entities\ClientMasterData\Addressees\Addressee;
use Datev\Entities\ClientMasterData\ClientCategories\ClientCategories;
use Datev\Entities\ClientMasterData\ClientCategoryTypes\ClientCategoryType;
use Datev\Entities\ClientMasterData\ClientGroups\ClientGroups;
use Datev\Entities\ClientMasterData\ClientGroupTypes\ClientGroupType;
use Datev\Entities\ClientMasterData\Clients\Client;
use Datev\Entities\ClientMasterData\Employees\Employee;
use Datev\Entities\ClientMasterData\Responsibilities\Responsibilities;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class MasterDataWritesOfflineTest extends TestCase {
    private const BASE = '/datev/api/master-data/v1';
    private const CLIENT = '0f1e2d3c-4b5a-4968-8776-a5b4c3d2e1f0';
    private const NEW_ID = '11112222-3333-4444-5555-666677778888';

    /**
     * @return array<string, array{string, string, Closure(MockClient): ?string}>
     */
    public static function creates(): array {
        return [
            'client with max-number' => ['/clients', '?max-number=99999',
                fn (MockClient $m) => (new ClientsEndpoint($m))->create(new Client(['id' => self::CLIENT, 'name' => 'Beispiel Werkstatt GmbH']), 99999)?->toString()],
            'addressee with national-right' => ['/addressees', '?national-right=austrian',
                fn (MockClient $m) => (new AddresseesEndpoint($m))->create(new Addressee(['current_short_name' => 'Beispiel', 'status' => 'active']), 'austrian')?->toString()],
            'employee' => ['/employees', '',
                fn (MockClient $m) => (new EmployeesEndpoint($m))->create(new Employee(['name' => 'Probe, Paula', 'initials' => 'PP']))?->toString()],
            'client category type' => ['/client-category-types', '',
                fn (MockClient $m) => (new ClientCategoryTypesEndpoint($m))->create(new ClientCategoryType(['short_name' => 'KAT-X', 'name' => 'Kategorie X']))?->toString()],
            'client group type' => ['/client-group-types', '',
                fn (MockClient $m) => (new ClientGroupTypesEndpoint($m))->create(new ClientGroupType(['short_name' => 'GRP-Y', 'name' => 'Gruppe Y']))?->toString()],
        ];
    }

    /**
     * @param Closure(MockClient): ?string $call
     */
    #[DataProvider('creates')]
    public function test_create_posts_once_and_reads_id_from_link(string $path, string $query, Closure $call): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . $path, 204, '', [
            'Link' => '<http://localhost:58454' . self::BASE . $path . '/' . self::NEW_ID . '>; rel=self',
        ]);

        $this->assertSame(self::NEW_ID, $call($mock));

        $request = $mock->getRecordedRequests()[0];
        $this->assertSame('POST', $request['method']);
        $this->assertSame(self::BASE . $path . $query, $request['uri']);
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $this->assertArrayNotHasKey('id', $request['options']['json'], 'Die Spec verbietet die ID im POST.');
        $this->assertNotSame([], $request['options']['json']);
    }

    public function test_create_reads_link_without_angle_brackets(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/employees', 204, '', [
            'Link' => 'http://localhost:58454' . self::BASE . '/employees/' . self::NEW_ID,
        ]);

        $id = (new EmployeesEndpoint($mock))->create(new Employee(['name' => 'Probe, Paul']));

        $this->assertSame(self::NEW_ID, $id?->toString());
    }

    /**
     * @return array<string, array{string, Closure(MockClient): bool}>
     */
    public static function updates(): array {
        $id = new ID(self::NEW_ID);

        return [
            'client' => ['/clients', fn (MockClient $m) => (new ClientsEndpoint($m))->update($id, new Client(['name' => 'Beispiel Werkstatt KG']))],
            'addressee' => ['/addressees', fn (MockClient $m) => (new AddresseesEndpoint($m))->update($id, new Addressee(['id' => 'veraltet', 'current_short_name' => 'Beispiel']))],
            'employee' => ['/employees', fn (MockClient $m) => (new EmployeesEndpoint($m))->update($id, new Employee(['initials' => 'PQ']))],
            'client category type' => ['/client-category-types', fn (MockClient $m) => (new ClientCategoryTypesEndpoint($m))->update($id, new ClientCategoryType(['short_name' => 'KAT-Z']))],
            'client group type' => ['/client-group-types', fn (MockClient $m) => (new ClientGroupTypesEndpoint($m))->update($id, new ClientGroupType(['short_name' => 'GRP-Z']))],
        ];
    }

    /**
     * @param Closure(MockClient): bool $call
     */
    #[DataProvider('updates')]
    public function test_update_puts_with_path_id_in_body(string $path, Closure $call): void {
        $mock = new MockClient;
        $mock->registerMockResponse('PUT', self::BASE . $path . '/' . self::NEW_ID, 204, '');

        $this->assertTrue($call($mock));

        $request = $mock->getRecordedRequests()[0];
        $this->assertSame('PUT', $request['method']);
        $this->assertSame(self::BASE . $path . '/' . self::NEW_ID, $request['uri']);
        $this->assertSame(self::NEW_ID, $request['options']['json']['id'], 'Die ID im Body folgt dem Pfad.');
    }

    /**
     * @return array<string, array{string, Closure(MockClient): bool}>
     */
    public static function clientAssignments(): array {
        $client = new ID(self::CLIENT);

        return [
            'responsibilities' => ['responsibilities', fn (MockClient $m) => (new ResponsibilitiesEndpoint($m))->updateForClient($client, new Responsibilities([
                ['id' => '345', 'area_of_responsibility_id' => 'AB', 'employee_number' => 1000],
                ['id' => '347', 'area_of_responsibility_id' => 'MV', 'employee_number' => 1000],
            ]))],
            'client-categories' => ['client-categories', fn (MockClient $m) => (new ClientCategoriesEndpoint($m))->updateForClient($client, new ClientCategories([
                ['id' => '22223333-4444-5555-6666-777788889999', 'client_category_type_id' => '33334444-5555-6666-7777-888899990000'],
                ['id' => '44445555-6666-7777-8888-999900001111', 'client_category_type_id' => '55556666-7777-8888-9999-000011112222'],
            ]))],
            'client-groups' => ['client-groups', fn (MockClient $m) => (new ClientGroupsEndpoint($m))->updateForClient($client, new ClientGroups([
                ['id' => '66667777-8888-9999-0000-111122223333', 'client_group_type_id' => '77778888-9999-0000-1111-222233334444'],
                ['id' => '88889999-0000-1111-2222-333344445555', 'client_group_type_id' => '99990000-1111-2222-3333-444455556666'],
            ]))],
        ];
    }

    /**
     * @param Closure(MockClient): bool $call
     */
    #[DataProvider('clientAssignments')]
    public function test_update_for_client_replaces_the_whole_list(string $suffix, Closure $call): void {
        $uri = self::BASE . '/clients/' . self::CLIENT . '/' . $suffix;
        $mock = new MockClient;
        $mock->registerMockResponse('PUT', $uri, 204, '');

        $this->assertTrue($call($mock));

        $request = $mock->getRecordedRequests()[0];
        $this->assertSame('PUT', $request['method']);
        $this->assertSame($uri, $request['uri']);
        $this->assertTrue(array_is_list($request['options']['json']), 'Der Body ist die Liste selbst.');
        $this->assertCount(2, $request['options']['json']);
    }

    public function test_get_client_reads_single_resource(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', self::BASE . '/clients/' . self::CLIENT, 200, ['id' => self::CLIENT, 'name' => 'Beispiel Werkstatt GmbH', 'number' => 10001]);

        $client = (new ClientsEndpoint($mock))->get(new ID(self::CLIENT));

        $this->assertNotNull($client);
        $this->assertSame('Beispiel Werkstatt GmbH', $client->getName());
        $this->assertCount(1, $mock->getRecordedRequests());
        $this->assertSame(self::BASE . '/clients/' . self::CLIENT, $mock->getRecordedRequests()[0]['uri']);
    }

    public function test_get_client_returns_null_when_unknown(): void {
        $mock = new MockClient;

        $this->assertNull((new ClientsEndpoint($mock))->get(new ID(self::CLIENT)));
    }
}
