<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PropertyTaxFilesEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\PropertyTaxFiles;

use Datev\API\Online\{Client, OnlineService};
use Datev\API\Online\Endpoints\PropertyTaxFiles\FilesEndpoint;
use Datev\Entities\Online\PropertyTaxFiles\Files\FileMetadata;
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use InvalidArgumentException;
use Tests\Contracts\OnlineEndpointTest;

class PropertyTaxFilesEndpointsTest extends OnlineEndpointTest {
    private const MASTER_CLIENT_ID = '9b2f2a52-1c1e-4b55-8f3a-0d1e2f3a4b5c';

    protected function getService(): OnlineService {
        return OnlineService::PropertyTaxFiles;
    }

    private static function metadata(): FileMetadata {
        return new FileMetadata(['description' => 'Kaufvertrag Musterweg 1', 'file_creation_time' => '2026-12-01T10:00:00Z', 'keywords' => 'Grundsteuer']);
    }

    public function test_upload_file_with_metadata(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', 'master-clients/' . self::MASTER_CLIENT_ID . '/files', 202, [
            'order_id' => 'o-1', 'file_name' => 'kaufvertrag.pdf', 'file_size' => 2048, 'upload_time' => '2026-12-17T09:00:00Z',
        ]);

        $order = (new FilesEndpoint($this->client))->upload(self::MASTER_CLIENT_ID, '%PDF-1.7', 'kaufvertrag.pdf', self::metadata());

        $request = $this->mockClient?->getRecordedRequests()[0] ?? [];
        $this->assertSame('POST', $request['method']);
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $parts = $request['options']['multipart'];
        $this->assertSame(['file', 'metadata'], array_column($parts, 'name'));
        $this->assertSame('kaufvertrag.pdf', $parts[0]['filename']);
        $this->assertSame('application/json', $parts[1]['headers']['Content-Type']);
        $this->assertSame('Kaufvertrag Musterweg 1', json_decode($parts[1]['contents'], true)['description']);

        $this->assertSame('o-1', $order?->getOrderId());
        $this->assertSame(2048, $order->getFileSize());
    }

    public function test_sandbox_upload_uses_the_datev_sandbox_path(): void {
        $handler = new MockHandler([new Response(202, ['Content-Type' => 'application/json'], '{"order_id":"o-2"}')]);
        $client = Client::forApiKey(OnlineService::PropertyTaxFiles, 'app-id', 'app-secret', true, null, false, new HttpClient(['handler' => HandlerStack::create($handler)]));
        $client->setRequestInterval(0.0);

        $order = (new FilesEndpoint($client))->upload(self::MASTER_CLIENT_ID, '%PDF-1.7', 'kaufvertrag.pdf', self::metadata());

        $request = $handler->getLastRequest();
        $this->assertNotNull($request);
        $this->assertSame('https://property-tax.api.datev.de/datev-sandbox/v2/master-clients/' . self::MASTER_CLIENT_ID . '/files', (string) $request->getUri());
        $this->assertSame('app-id', $request->getHeaderLine('X-Datev-Client-Id'));
        $this->assertSame('o-2', $order?->getOrderId());
    }

    public function test_master_client_id_is_required(): void {
        $this->expectException(InvalidArgumentException::class);

        (new FilesEndpoint($this->client))->upload('', 'x', 'x.pdf', self::metadata());
    }
}
