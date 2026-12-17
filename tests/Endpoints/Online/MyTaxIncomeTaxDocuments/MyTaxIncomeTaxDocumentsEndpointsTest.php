<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : MyTaxIncomeTaxDocumentsEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\MyTaxIncomeTaxDocuments;

use Datev\API\Online\Endpoints\MyTaxIncomeTaxDocuments\{ClientsEndpoint, DocumentsEndpoint, FoldersEndpoint, TaxYearsEndpoint};
use Datev\API\Online\OnlineService;
use Datev\Entities\Online\MyTaxIncomeTaxDocuments\Documents\IncomeTaxMetadataUpload;
use InvalidArgumentException;
use Tests\Contracts\OnlineEndpointTest;

class MyTaxIncomeTaxDocumentsEndpointsTest extends OnlineEndpointTest {
    private const CLIENT_ID = '1234567-123-0';

    private const FOLDER_ID = 'c9c6378c-0d17-4a11-b58a-ca0ba9ee05e1';

    protected function getService(): OnlineService {
        return OnlineService::MyTaxIncomeTaxDocuments;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function requests(): array {
        return $this->mockClient?->getRecordedRequests() ?? [];
    }

    public function test_search_clients_with_total_items(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'clients', 200, [
            ['client_id' => self::CLIENT_ID, 'client_name' => 'Erika Beispiel', 'client_lueid' => 'a1', 'client_zmoid' => 'b2'],
        ], ['Content-Type' => 'application/json', 'Total-Items' => '17']);

        $page = (new ClientsEndpoint($this->client))->searchPage(['top' => 1, 'skip' => 5, 'search-text' => 'Beispiel', 'hide-inactive-omd-clients' => true]);

        $this->assertSame('clients?top=1&skip=5&search-text=Beispiel&hide-inactive-omd-clients=true', $this->requests()[0]['uri']);
        $this->assertSame(17, $page->getTotalItems());
        $this->assertSame('Erika Beispiel', $page->getItems()?->getFirstValue()?->getClientName());
    }

    public function test_get_client(): void {
        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID, 200, ['client_id' => self::CLIENT_ID, 'client_name' => 'Erika Beispiel']);

        $client = (new ClientsEndpoint($this->client))->get(self::CLIENT_ID);

        if ($this->isUsingMock()) {
            $this->assertSame(self::CLIENT_ID, $client?->getClientId());
        }
    }

    public function test_tax_years_read_and_create(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/tax-years', 200, ['tax_years' => [2024, 2025], 'addable_tax_years' => [2026]]);
        $this->registerMockResponse('POST', 'clients/' . self::CLIENT_ID . '/tax-years', 201, '');

        $endpoint = new TaxYearsEndpoint($this->client, self::CLIENT_ID);
        $years = $endpoint->getTaxYears();
        $endpoint->create(2026);

        $this->assertSame([2024, 2025], $years?->getTaxYears());
        $this->assertSame([2026], $years->getAddableTaxYears());

        $create = $this->requests()[1];
        $this->assertSame('POST', $create['method']);
        $this->assertSame(['tax_year' => 2026], $create['options']['json']);
        $this->assertFalse($create['options']['retry_non_idempotent']);
    }

    public function test_folders_are_read_in_the_requested_language(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('GET', 'clients/' . self::CLIENT_ID . '/tax-years/2025/folders', 200, [
            'id' => 'root',
            'name' => 'Belege 2025',
            'sub_folders' => [
                ['id' => self::FOLDER_ID, 'name' => 'Kinder', 'main_folder' => true, 'folder_key' => '010', 'sub_folders' => [
                    ['id' => 'sub-1', 'name' => 'Kita', 'main_folder' => false, 'sub_folders' => []],
                ]],
            ],
        ]);

        $root = (new FoldersEndpoint($this->client, self::CLIENT_ID))->getFolders(2025, 'en');

        $this->assertSame('en', $this->requests()[0]['options']['headers']['Accept-Language']);
        $main = $root?->getSubFolders()?->getFirstValue();
        $this->assertTrue($main?->isMainFolder());
        $this->assertSame('010', $main->getFolderKey());
        $this->assertSame('Kita', $main->getSubFolders()?->getFirstValue()?->getName());
        $this->assertFalse($main->getSubFolders()->getFirstValue()->isMainFolder());
    }

    public function test_upload_document_with_metadata(): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse('POST', 'clients/' . self::CLIENT_ID . '/tax-years/2025/folders/' . self::FOLDER_ID . '/documents', 200, [
            'document_id' => 'd-1', 'client_id' => self::CLIENT_ID, 'source' => 'Beispiel-App', 'tax_year' => 2025, 'folder_id' => self::FOLDER_ID, 'note' => 'Kita-Rechnung',
        ]);

        $metadata = (new DocumentsEndpoint($this->client, self::CLIENT_ID))->upload(2025, self::FOLDER_ID, '%PDF-1.7', 'kita.pdf', new IncomeTaxMetadataUpload(['source' => 'Beispiel-App', 'note' => 'Kita-Rechnung']));

        $request = $this->requests()[0];
        $this->assertSame('POST', $request['method']);
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $parts = $request['options']['multipart'];
        $this->assertSame(['file', 'document'], array_column($parts, 'name'));
        $this->assertSame('kita.pdf', $parts[0]['filename']);
        $this->assertSame('%PDF-1.7', $parts[0]['contents']);
        $this->assertSame(['source' => 'Beispiel-App', 'note' => 'Kita-Rechnung'], json_decode($parts[1]['contents'], true));
        $this->assertSame('application/json', $parts[1]['headers']['Content-Type']);

        $this->assertSame('d-1', $metadata?->getDocumentId());
        $this->assertSame(2025, $metadata->getTaxYear());
    }

    public function test_missing_ids_are_rejected(): void {
        $this->expectException(InvalidArgumentException::class);

        (new DocumentsEndpoint($this->client, self::CLIENT_ID))->upload(2025, '', 'x', 'x.pdf', new IncomeTaxMetadataUpload(['source' => 'Beispiel-App']));
    }
}
