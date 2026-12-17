<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : AccountingFileImportEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\AccountingFileImport;

use Datev\API\Online\{Client, OnlineService};
use Datev\API\Online\Endpoints\AccountingFileImport\{ImportEndpoint, ImportLogsEndpoint};
use Datev\Entities\Online\AccountingFileImport\Imports\ImportSource;
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Tests\Contracts\OnlineEndpointTest;

class AccountingFileImportEndpointsTest extends OnlineEndpointTest {
    private const CLIENT_ID = '1234567-12345';

    private const LOG_ID = '3f1c2b4a-5d6e-4f70-8a9b-0c1d2e3f4a5b';

    protected function getService(): OnlineService {
        return OnlineService::AccountingFileImport;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function requests(): array {
        return $this->mockClient?->getRecordedRequests() ?? [];
    }

    private static function source(): ImportSource {
        return new ImportSource([
            'source_client_id' => 'K-100',
            'source_client_name' => 'Beispiel Werkstatt GmbH',
            'source_client_uri' => 'https://erp.example/clients/100',
            'source_user_email' => 'buchhaltung@werkstatt.example',
        ]);
    }

    public function test_import_sends_xml_source_fields_and_headers(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', 'clients/' . self::CLIENT_ID . '/files/import', 303, '', ['Location' => '/accounting/v2/import-logs/' . self::LOG_ID]);

        $location = (new ImportEndpoint($this->client, self::CLIENT_ID))->upload('<rsm:CrossIndustryInvoice/>', self::LOG_ID . '.xml', self::source(), 'req-1', 'Beispiel-ERP', '4.2', 'Beispiel Software');

        $request = $this->requests()[0];
        $this->assertSame('POST', $request['method']);
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $this->assertFalse($request['options']['allow_redirects']);
        $this->assertSame([
            'Request-Id' => 'req-1',
            'Client-Application-Name' => 'Beispiel-ERP',
            'Client-Application-Version' => '4.2',
            'Client-Application-Vendor' => 'Beispiel Software',
        ], $request['options']['headers']);

        $parts = $request['options']['multipart'];
        $this->assertSame(['file', 'source_client_id', 'source_client_name', 'source_client_uri', 'source_user_email'], array_column($parts, 'name'));
        $this->assertSame('application/xml', $parts[0]['headers']['Content-Type']);
        $this->assertSame(self::LOG_ID . '.xml', $parts[0]['filename']);
        $this->assertSame('buchhaltung@werkstatt.example', $parts[4]['contents']);

        $this->assertSame(self::LOG_ID, $location?->getJobId());
    }

    public function test_import_does_not_follow_the_redirect(): void {
        // Nur eine Antwort in der Warteschlange: ein Folgen des 303 liefe ins Leere.
        $handler = new MockHandler([new Response(303, ['Location' => '/accounting/v2/import-logs/' . self::LOG_ID])]);
        $client = Client::forApiKey(OnlineService::AccountingFileImport, 'app-id', 'app-secret', false, null, false, new HttpClient(['handler' => HandlerStack::create($handler)]));
        $client->setRequestInterval(0.0);

        $location = (new ImportEndpoint($client, self::CLIENT_ID))->upload('<rsm:CrossIndustryInvoice/>', 'rechnung.xml', new ImportSource(['source_client_id' => 'K-100']));

        $request = $handler->getLastRequest();
        $this->assertNotNull($request);
        $this->assertSame('https://accounting-file-import.api.datev.de/platform/v2/clients/' . self::CLIENT_ID . '/files/import', (string) $request->getUri());
        $this->assertStringContainsString('multipart/form-data', $request->getHeaderLine('Content-Type'));
        $this->assertSame(0, $handler->count());
        $this->assertSame(self::LOG_ID, $location?->getJobId());
    }

    public function test_import_logs(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $log = [
            'id' => self::LOG_ID,
            'correlation_id' => 'req-1',
            'timestamp' => '2026-12-17T09:30:00Z',
            'source' => [
                'user' => ['email' => 'buchhaltung@werkstatt.example'],
                'application' => ['name' => 'Beispiel-ERP', 'vendor' => 'Beispiel Software', 'version' => '4.2'],
                'client' => ['url' => 'https://erp.example/clients/100', 'name' => 'Beispiel Werkstatt GmbH'],
            ],
            'affected_objects' => [[
                'type' => 'invoice',
                'id' => 'RE-0001',
                'status' => 'failed',
                'validation_errors' => [['id' => 'BR-16', 'description' => 'Rechnungsposition fehlt', 'severity' => 'error', 'affected_fields' => ['IncludedSupplyChainTradeLineItem']]],
            ]],
        ];
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/files/import-logs', 200, [$log]);
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/files/import-logs/' . self::LOG_ID, 200, [$log]);

        $endpoint = new ImportLogsEndpoint($this->client, self::CLIENT_ID);
        $logs = $endpoint->search(['skip' => 10, 'top' => 5]);
        $single = $endpoint->get(self::LOG_ID);

        $this->assertSame('clients/' . self::CLIENT_ID . '/files/import-logs?skip=10&top=5', $this->requests()[0]['uri']);
        $this->assertSame(1, $logs?->count());

        $entry = $single?->getFirstValue();
        $this->assertSame('Beispiel-ERP', $entry?->getSource()?->getApplication()?->getName());
        $this->assertSame('buchhaltung@werkstatt.example', $entry->getSource()->getUser()?->getEmail());
        $object = $entry->getAffectedObjects()?->getFirstValue();
        $this->assertSame('failed', $object?->getStatus());
        $message = $object->getValidationMessages()?->getFirstValue();
        $this->assertSame('BR-16', $message?->getId());
        $this->assertSame(['IncludedSupplyChainTradeLineItem'], $message->getAffectedFields());
    }
}
