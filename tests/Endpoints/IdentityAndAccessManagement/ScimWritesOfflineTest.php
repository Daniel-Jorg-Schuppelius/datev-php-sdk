<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ScimWritesOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\IdentityAndAccessManagement;

use APIToolkit\Entities\ID;
use Datev\API\Desktop\Endpoints\IdentityAndAccessManagement\{GroupsEndpoint, UsersEndpoint};
use Datev\Entities\IdentityAndAccessManagement\Groups\Group;
use Datev\Entities\IdentityAndAccessManagement\Users\User;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class ScimWritesOfflineTest extends TestCase {
    private const BASE = '/datev/api/iam/v1';
    private const USER = 'f66a81fb-2681-45ec-81b0-ce8346baac07';
    private const GROUP = 'a077bae8-e669-4b3a-851b-35b2079d2acd';
    private const USER_EXTENSION = 'urn:ietf:params:scim:schemas:extension:datev:2.0:user';
    private const GROUP_EXTENSION = 'urn:ietf:params:scim:schemas:extension:datev:2.0:group';

    private function newUser(): User {
        return new User([
            'id' => '00000000-0000-0000-0000-000000000001',
            'display_name' => 'Probe, Paula',
            'name' => ['given_name' => 'Paula', 'family_name' => 'Probe'],
            'active' => true,
            'groups' => [['value' => self::GROUP, '$ref' => self::BASE . '/Groups/' . self::GROUP]],
            self::USER_EXTENSION => ['valid_from' => '2026-01-01', 'initials' => 'PP'],
        ]);
    }

    public function test_create_user_reads_id_from_link_and_sends_scim_keys(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/Users', 204, '', [
            'Link' => '<https://127.0.0.1:58452' . self::BASE . '/Users/' . self::USER . '>; rel="self"',
        ]);

        $user = (new UsersEndpoint($mock))->create($this->newUser());

        $this->assertSame(self::USER, $user?->getID()?->toString());

        $request = $mock->getRecordedRequests()[0];
        $sent = $request['options']['json'];
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $this->assertArrayNotHasKey('id', $sent);
        $this->assertSame(['valid_from' => '2026-01-01', 'initials' => 'PP'], $sent[self::USER_EXTENSION]);
        $this->assertArrayNotHasKey('datev_extension', $sent);
        $this->assertSame(self::BASE . '/Groups/' . self::GROUP, $sent['groups'][0]['$ref']);
    }

    public function test_create_user_reads_body_when_one_comes(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/Users', 201, ['id' => self::USER, 'display_name' => 'Probe, Paula']);

        $user = (new UsersEndpoint($mock))->create($this->newUser());

        $this->assertSame('Probe, Paula', $user?->getDisplayName());
    }

    public function test_update_and_delete_user(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('PUT', self::BASE . '/Users/' . self::USER, 204, '');
        $mock->registerMockResponse('DELETE', self::BASE . '/Users/' . self::USER, 204, '');
        $users = new UsersEndpoint($mock);

        $this->assertTrue($users->update(new ID(self::USER), $this->newUser()));
        $this->assertTrue($users->delete(new ID(self::USER)));

        [$put, $delete] = $mock->getRecordedRequests();
        $this->assertSame(self::USER, $put['options']['json']['id'], 'Die ID im Body folgt dem Pfad.');
        $this->assertArrayHasKey(self::USER_EXTENSION, $put['options']['json']);
        $this->assertSame('DELETE', $delete['method']);
    }

    public function test_group_writes(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/Groups', 204, '', [
            'Link' => '<https://127.0.0.1:58452' . self::BASE . '/Groups/' . self::GROUP . '>; rel="self"',
        ]);
        $mock->registerMockResponse('PUT', self::BASE . '/Groups/' . self::GROUP, 204, '');
        $mock->registerMockResponse('DELETE', self::BASE . '/Groups/' . self::GROUP, 204, '');
        $groups = new GroupsEndpoint($mock);
        $group = new Group([
            'display_name' => 'Sachbearbeitung Probe',
            'members' => [['value' => self::USER, '$ref' => self::BASE . '/Users/' . self::USER]],
            self::GROUP_EXTENSION => ['description' => 'Testgruppe'],
        ]);

        $this->assertSame(self::GROUP, $groups->create($group)?->getID()?->toString());
        $this->assertTrue($groups->update(new ID(self::GROUP), $group));
        $this->assertTrue($groups->delete(new ID(self::GROUP)));

        [$post, $put] = $mock->getRecordedRequests();
        $this->assertFalse($post['options']['retry_non_idempotent']);
        $this->assertSame(['description' => 'Testgruppe'], $post['options']['json'][self::GROUP_EXTENSION]);
        $this->assertSame(self::BASE . '/Users/' . self::USER, $post['options']['json']['members'][0]['$ref']);
        $this->assertSame(self::GROUP, $put['options']['json']['id']);
    }
}
