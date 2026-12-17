<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TraffiqxInvoiceEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\TraffiqxInvoice;

use Datev\API\Online\Endpoints\TraffiqxInvoice\{InboxDocumentsEndpoint, OutboxDocumentsEndpoint, OutboxEndpoint};
use Datev\API\Online\OnlineService;
use Datev\Entities\Online\Common\Documents\BinaryDocument;
use Datev\Entities\Online\TraffiqxInvoice\Outbox\DeliveryParameter;
use Datev\Entities\Online\TraffiqxInvoice\OutboxDocuments\DocumentStatus;
use InvalidArgumentException;
use Tests\Contracts\OnlineEndpointTest;

class TraffiqxInvoiceEndpointsTest extends OnlineEndpointTest {
    private const TRAFFIQX_ID = 'TX-0000012345';

    private const DOCUMENT_ID = '6a7b8c9d-0e1f-4a2b-8c3d-4e5f6a7b8c9d';

    private const APP = 'Beispiel-Buchhaltung';

    protected function getService(): OnlineService {
        return OnlineService::TraffiqxInvoice;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function requests(): array {
        return $this->mockClient?->getRecordedRequests() ?? [];
    }

    private function base(): string {
        return 'traffiqx-clients/' . self::TRAFFIQX_ID;
    }

    public function test_inbox_search_download_and_metadata(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', $this->base() . '/inbox-documents', 200, [
            ['document_id' => self::DOCUMENT_ID, 'downloaded' => false, 'href' => '/traffiqx-clients/' . self::TRAFFIQX_ID . '/inbox-documents/' . self::DOCUMENT_ID],
        ]);
        $this->registerMockResponse('GET', $this->base() . '/inbox-documents/' . self::DOCUMENT_ID, 200, 'PK-zip', ['Content-Type' => 'application/zip', 'Content-Disposition' => 'attachment; filename="rechnung.zip"']);
        $this->registerMockResponse('GET', $this->base() . '/inbox-documents/' . self::DOCUMENT_ID . '/metadata', 200, [
            'invoice_date' => '2026-12-01', 'invoice_number' => 'RE-0815', 'gross_total' => 119.5, 'currency_code' => 'EUR',
            'seller_name' => 'Beispiel Lieferant GmbH', 'buyer_name' => 'Beispiel Werkstatt GmbH', 'invoice_type' => 'INVOICE',
            'document_format' => 'XRECHNUNG_CII', 'date_of_receipt' => '2026-12-02T08:00:00Z', 'en_16931_compliant' => true, 'downloaded' => true,
        ]);

        $endpoint = new InboxDocumentsEndpoint($this->client, self::TRAFFIQX_ID, self::APP);
        $ids = $endpoint->search(['downloaded' => false, 'from_date' => '2026-12-01T00:00:00Z']);
        $zip = $endpoint->download(self::DOCUMENT_ID);
        $metadata = $endpoint->getMetadata(self::DOCUMENT_ID);

        $requests = $this->requests();
        $this->assertSame($this->base() . '/inbox-documents?downloaded=false&from_date=2026-12-01T00%3A00%3A00Z', $requests[0]['uri']);
        foreach ($requests as $request) {
            $this->assertSame(self::APP, $request['options']['headers']['X-App-Display-Name']);
        }
        $this->assertSame('application/zip', $requests[1]['options']['headers']['Accept']);

        $this->assertFalse($ids?->getFirstValue()?->isDownloaded());
        $this->assertSame('PK-zip', $zip?->content);
        $this->assertSame('rechnung.zip', $zip->filename);
        $this->assertSame('119.50', $metadata?->getGrossTotal()?->getAmount());
        $this->assertTrue($metadata->isEn16931Compliant());
    }

    public function test_outbox_uploads_are_not_retried(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $result = ['document_id' => self::DOCUMENT_ID, 'href' => '/traffiqx-clients/' . self::TRAFFIQX_ID . '/outbox-documents/' . self::DOCUMENT_ID];
        $this->registerMockResponse('POST', $this->base() . '/outbox/zugferd-data', 201, $result);
        $this->registerMockResponse('POST', $this->base() . '/outbox/structured-data', 201, $result);

        $endpoint = new OutboxEndpoint($this->client, self::TRAFFIQX_ID, self::APP);
        $zugferd = $endpoint->uploadZugferd('%PDF-1.7', 'rechnung.pdf');
        $endpoint->uploadStructuredData('<Invoice/>', 'rechnung.xml', '%PDF-1.7', 'ansicht.pdf', new DeliveryParameter(['preferred_format' => 'XRECHNUNG_UBL']));

        [$first, $second] = $this->requests();
        foreach ([$first, $second] as $request) {
            $this->assertSame('POST', $request['method']);
            $this->assertFalse($request['options']['retry_non_idempotent']);
            $this->assertSame(self::APP, $request['options']['headers']['X-App-Display-Name']);
        }

        $this->assertSame(['data'], array_column($first['options']['multipart'], 'name'));
        $this->assertSame('application/pdf', $first['options']['multipart'][0]['headers']['Content-Type']);
        $this->assertSame(self::DOCUMENT_ID, $zugferd?->getDocumentId());

        $parts = $second['options']['multipart'];
        $this->assertSame(['data', 'view_component', 'delivery_params'], array_column($parts, 'name'));
        $this->assertSame(['application/xml', 'application/pdf', 'application/json'], array_map(static fn (array $part): string => $part['headers']['Content-Type'], $parts));
        $this->assertSame(['preferred_format' => 'XRECHNUNG_UBL'], json_decode($parts[2]['contents'], true));
    }

    public function test_outbox_documents(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', $this->base() . '/outbox-documents', 200, [
            ['document_id' => self::DOCUMENT_ID, 'status' => 'DELIVERED', 'downloaded' => false, 'href' => 'x'],
        ]);
        $this->registerMockResponse('GET', $this->base() . '/outbox-documents/' . self::DOCUMENT_ID . '/status', 200, ['status' => 'FAILED', 'error_code' => 'E-42', 'error_details' => 'Empfänger unbekannt', 'downloaded' => false]);
        $this->registerMockResponse('GET', $this->base() . '/outbox-documents/' . self::DOCUMENT_ID . '/metadata', 200, [
            'invoice_number' => 'RE-0816', 'gross_total' => 59.9, 'currency_code' => 'EUR', 'send_date' => '2026-12-03T10:00:00Z',
            'delivery_channel' => ['name' => 'PEPPOL', 'address' => '0204:991-12345-67'],
            'status' => ['status' => 'DELIVERED', 'downloaded' => true],
        ]);

        $endpoint = new OutboxDocumentsEndpoint($this->client, self::TRAFFIQX_ID, self::APP);
        $ids = $endpoint->search(['downloaded' => true, 'status' => 'DELIVERED']);
        $status = $endpoint->getStatus(self::DOCUMENT_ID);
        $metadata = $endpoint->getMetadata(self::DOCUMENT_ID);

        $this->assertSame($this->base() . '/outbox-documents?downloaded=true&status=DELIVERED', $this->requests()[0]['uri']);
        $this->assertSame('DELIVERED', $ids?->getFirstValue()?->getStatus());
        $this->assertSame('E-42', $status?->getErrorCode());
        $this->assertSame('PEPPOL', $metadata?->getDeliveryChannel()?->getName());
        $this->assertTrue($metadata->getStatus()?->isDownloaded());
        $this->assertSame('59.90', $metadata->getGrossTotal()?->getAmount());
    }

    public function test_outbox_download_returns_the_zip_or_the_processing_state(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $endpoint = new OutboxDocumentsEndpoint($this->client, self::TRAFFIQX_ID);
        $uri = $this->base() . '/outbox-documents/' . self::DOCUMENT_ID;

        $this->registerMockResponse('GET', $uri, 202, ['status' => 'PROCESSING', 'downloaded' => false]);
        $pending = $endpoint->download(self::DOCUMENT_ID);
        $this->assertInstanceOf(DocumentStatus::class, $pending);
        $this->assertSame('PROCESSING', $pending->getStatus());
        // Ohne gesetzten Anzeigenamen kommt der Header vom Client.
        $this->assertArrayNotHasKey('X-App-Display-Name', $this->requests()[0]['options']['headers']);

        $this->registerMockResponse('GET', $uri, 200, 'PK-zip', ['Content-Type' => 'application/zip']);
        $done = $endpoint->download(self::DOCUMENT_ID);
        $this->assertInstanceOf(BinaryDocument::class, $done);
        $this->assertSame('application/zip', $done->contentType);
    }

    public function test_ids_are_required(): void {
        $this->expectException(InvalidArgumentException::class);

        (new OutboxDocumentsEndpoint($this->client, ''))->getStatus(self::DOCUMENT_ID);
    }
}
