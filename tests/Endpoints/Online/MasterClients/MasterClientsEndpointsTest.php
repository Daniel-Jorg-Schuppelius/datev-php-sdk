<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MasterClientsEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\MasterClients;

use Datev\API\Online\Endpoints\MasterClients\{
    AppsEndpoint,
    CountryCodesEndpoint,
    DataEnvironmentsEndpoint,
    LegalFormsEndpoint,
    MasterClientsEndpoint,
    OrgInfoEndpoint,
    RelationTargetsEndpoint
};
use Datev\API\Online\OnlineService;
use Datev\Entities\Online\MasterClients\Apps\AppUpdate;
use Datev\Entities\Online\MasterClients\MasterClients\{MasterClient, MasterClientSearch};
use Tests\Contracts\OnlineEndpointTest;

class MasterClientsEndpointsTest extends OnlineEndpointTest {
    private const ID = '9b2f2a52-1c1e-4b55-8f3a-0d1e2f3a4b5c';

    private const OTHER_ID = '5d6e7f80-91a2-4b3c-8d4e-5f6a7b8c9d0e';

    protected function getService(): OnlineService {
        return OnlineService::MasterClients;
    }

    /**
     * @return array<string, mixed>
     */
    private static function masterClient(): array {
        return [
            'id' => self::ID,
            'data_environment_number' => 455148,
            'etag' => '1a2b3c',
            'container' => [
                'name' => 'Beispiel Werkstatt GmbH',
                'number' => 10010,
                'consultant_number' => 1234567,
                'status' => 'active',
                'type' => 'legal_person',
                'authorized_recipient_for_legal_person' => true,
                'invoice_recipients' => [['display_name' => 'Beispiel Werkstatt GmbH', 'billing_emails' => [['email' => 'rechnung@werkstatt.example']]]],
                'addressees' => [[
                    'type' => 'legal_person',
                    'current_company_name' => 'Beispiel Werkstatt GmbH',
                    'company_names' => [['value' => 'Beispiel Werkstatt GmbH', 'valid_from' => '2020-01-01']],
                    'detail' => ['current_registration_number' => 'HRB 4711', 'federal_states_mad_of_legal_person' => [['value' => 9, 'valid_from' => '2020-01-01']]],
                    'addresses' => [['type' => 'street', 'street' => 'Musterweg 1', 'postal_code' => '90000', 'city' => 'Musterstadt', 'is_main_street_address' => true]],
                    'bank_accounts' => [['iban' => 'DE02120300000000202051', 'is_main_bank_account' => true]],
                ]],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function requests(): array {
        return $this->mockClient?->getRecordedRequests() ?? [];
    }

    public function test_get_master_client_with_query_and_etag(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'master-clients/' . self::ID, 200, self::masterClient(), ['Content-Type' => 'application/json', 'ETag' => '1a2b3c']);

        $client = (new MasterClientsEndpoint($this->client))->get(self::ID, ['business-partner-id' => 4711, 'expand' => true], 'ffff');

        $request = $this->requests()[0];
        $this->assertSame('master-clients/' . self::ID . '?business-partner-id=4711&expand=true', $request['uri']);
        $this->assertSame('ffff', $request['options']['headers']['if-none-match']);

        $this->assertInstanceOf(MasterClient::class, $client);
        $this->assertSame(455148, $client->getDataEnvironmentNumber());
        $container = $client->getContainer();
        $this->assertSame('Beispiel Werkstatt GmbH', $container?->getName());
        $this->assertTrue($container->isAuthorizedRecipientForLegalPerson());
        $this->assertSame('rechnung@werkstatt.example', $container->getInvoiceRecipients()?->getFirstValue()?->getBillingEmails()?->getFirstValue()?->getEmail());

        $addressee = $container->getAddressees()?->getFirstValue();
        $this->assertSame('HRB 4711', $addressee?->getDetail()?->getCurrentRegistrationNumber());
        $this->assertSame(9, $addressee->getDetail()->getFederalStatesMadOfLegalPerson()?->getFirstValue()?->getValue());
        $this->assertSame('2020-01-01', $addressee->getCompanyNames()?->getFirstValue()?->getValidFrom());
        $this->assertTrue($addressee->getAddresses()?->getFirstValue()?->isMainStreetAddress());
        $this->assertSame('DE02120300000000202051', $addressee->getBankAccounts()?->getFirstValue()?->getIban());
    }

    public function test_unchanged_master_client_returns_null(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'master-clients/' . self::ID . '/consultant-client', 304, '');

        $this->assertNull((new MasterClientsEndpoint($this->client))->getConsultantClient(self::ID, ['expand' => false], '1a2b3c'));
        $this->assertSame('master-clients/' . self::ID . '/consultant-client?expand=false', $this->requests()[0]['uri']);
    }

    public function test_corporate_structure(): void {
        $this->registerMockResponse('GET', 'master-clients/' . self::ID . '/corporate-structure', 200, [
            'organization_name' => 'Kanzlei Beispiel', 'organization_number' => 1, 'establishment_name' => 'Hauptsitz', 'establishment_number' => 2,
        ]);

        $structure = (new MasterClientsEndpoint($this->client))->getCorporateStructure(self::ID);

        if ($this->isUsingMock()) {
            $this->assertSame('Kanzlei Beispiel', $structure?->getOrganizationName());
            $this->assertSame(2, $structure->getEstablishmentNumber());
        }
    }

    public function test_search_pages_with_total_count(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'master-clients', 200, [self::masterClient()], ['Content-Type' => 'application/json', 'Total-Count' => '42']);

        $page = (new MasterClientsEndpoint($this->client))->searchPage(['search-term' => 'Werkstatt', 'status' => 'active', 'top' => 10, 'skip' => 20, 'orderby' => 'name+asc']);

        $this->assertSame('master-clients?search-term=Werkstatt&status=active&top=10&skip=20&orderby=name%2Basc', $this->requests()[0]['uri']);
        $this->assertSame(42, $page->getTotalItems());
        $this->assertSame(self::ID, $page->getItems()?->getFirstValue()?->getId());
    }

    public function test_search_by_ids_is_a_read_and_may_be_retried(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', 'master-clients/search', 200, [self::masterClient()]);

        $search = new MasterClientSearch(['ids' => [self::ID], 'ids_and_updated' => [['id' => self::OTHER_ID, 'etag' => '00ff']]]);
        $clients = (new MasterClientsEndpoint($this->client))->searchByIds($search, true);

        $request = $this->requests()[0];
        $this->assertSame('POST', $request['method']);
        $this->assertSame('master-clients/search?expand=true', $request['uri']);
        $this->assertTrue($request['options']['retry_non_idempotent']);
        $this->assertSame(['ids' => [self::ID], 'ids_and_updated' => [['id' => self::OTHER_ID, 'etag' => '00ff']]], $request['options']['json']);
        $this->assertSame(1, $clients?->count());
    }

    public function test_update_app_bricks(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('PUT', 'apps', 200, '');

        (new AppsEndpoint($this->client))->update(new AppUpdate(['brick_contexts' => [['key' => 'client-overview', 'bricks' => ['tax', 'payroll']]]]));

        $request = $this->requests()[0];
        $this->assertSame('PUT', $request['method']);
        $this->assertSame('apps', $request['uri']);
        $this->assertSame(['brick_contexts' => [['key' => 'client-overview', 'bricks' => ['tax', 'payroll']]]], $request['options']['json']);
    }

    public function test_relation_targets_follow_the_cursor(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $first = 'relation-targets?data-environment-number=455148&type=natural_person&type=marriage&page-size=2';
        $this->registerMockResponse('GET', $first, 200, [
            ['id' => self::ID, 'type' => 'natural_person', 'display_name' => 'Erika Beispiel', 'date_of_birth' => '1980-05-01'],
            ['id' => self::OTHER_ID, 'type' => 'marriage', 'display_name' => 'Erika und Max Beispiel'],
        ], ['Content-Type' => 'application/json', 'Next-Cursor' => 'c2']);
        $this->registerMockResponse('GET', 'relation-targets?data-environment-number=455148&cursor=c2&type=natural_person&type=marriage&page-size=2', 200, [
            ['id' => '0a1b2c3d-4e5f-4a6b-8c7d-8e9f0a1b2c3d', 'type' => 'natural_person', 'display_name' => 'Max Beispiel', 'postal_code' => '90000', 'city' => 'Musterstadt'],
        ]);

        $endpoint = new RelationTargetsEndpoint($this->client);
        $targets = iterator_to_array($endpoint->iterate(455148, ['type' => ['natural_person', 'marriage'], 'page-size' => 2]), false);

        $this->assertSame($first, $this->requests()[0]['uri']);
        $this->assertCount(3, $targets);
        $this->assertSame('Erika Beispiel', $targets[0]->getDisplayName());
        $this->assertSame('Musterstadt', $targets[2]->getCity());
    }

    public function test_catalogs_and_data_environment(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'org-info', 200, [[
            'business_partner' => ['name' => 'Kanzlei Beispiel', 'number' => 1234567, 'type' => 'CONSULTANT', 'is_home' => true],
            'data_environments' => [['number' => 455148, 'consultant_number' => 1234567, 'flags' => ['TESTDATA']]],
        ]]);
        $this->registerMockResponse('GET', 'legal-forms', 200, [['id' => 'S00010', 'short_name' => 'GmbH', 'nation' => 'DE', 'type' => 2]]);
        $this->registerMockResponse('GET', 'country-codes', 200, [['id' => 'DE', 'name' => 'Deutschland']]);
        $this->registerMockResponse('GET', 'data-environments/455148', 200, [
            'number' => 455148,
            'organizations' => [['name' => 'Kanzlei Beispiel', 'status' => 'active', 'establishments' => [['name' => 'Hauptsitz', 'number' => 1]]]],
        ]);

        $orgInfo = (new OrgInfoEndpoint($this->client))->search()?->getFirstValue();
        $this->assertTrue($orgInfo?->getBusinessPartner()?->isHome());
        $this->assertSame(['TESTDATA'], $orgInfo->getDataEnvironments()?->getFirstValue()?->getFlags());

        $this->assertSame('GmbH', (new LegalFormsEndpoint($this->client))->search()?->getFirstValue()?->getShortName());
        $this->assertSame('Deutschland', (new CountryCodesEndpoint($this->client))->search()?->getFirstValue()?->getName());

        $environment = (new DataEnvironmentsEndpoint($this->client))->get(455148, 'organizations');
        $this->assertSame('data-environments/455148?expand=organizations', $this->requests()[3]['uri']);
        $this->assertSame('Hauptsitz', $environment?->getOrganizations()?->getFirstValue()?->getEstablishments()?->getFirstValue()?->getName());
    }
}
