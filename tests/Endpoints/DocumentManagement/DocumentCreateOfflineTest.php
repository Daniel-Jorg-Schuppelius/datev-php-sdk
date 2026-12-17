<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentCreateOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\DocumentManagement;

use Datev\API\Desktop\Endpoints\DocumentManagement\DocumentsEndpoint;
use Datev\Entities\DocumentManagement\Documents\Document;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class DocumentCreateOfflineTest extends TestCase {
    private function newDocument(): Document {
        return new Document([
            'correspondence_partner_guid' => '11111111-2222-3333-4444-555555555555',
            'class' => ['id' => 1],
            'domain' => ['id' => 1],
            'folder' => ['id' => 3],
            'register' => ['id' => 12],
            'description' => 'Jahresabschluss 2025',
            'keywords' => 'Ablage ÄÖÜ',
            'year' => 2025,
            'amount' => 1250.5,
            'structure_items' => [['name' => 'abschluss.pdf', 'counter' => 1, 'type' => 2, 'document_file_id' => 4711]],
        ]);
    }

    public function test_create_posts_document_once_without_retry(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', '/datev/api/dms/v2/documents', 200, [
            'id' => 'aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee',
            'number' => 815,
        ]);

        $created = (new DocumentsEndpoint($mock))->create($this->newDocument());

        $this->assertNotNull($created);
        $this->assertSame('aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee', (string) $created->getID());
        $this->assertSame(815, $created->getNumber());

        $recorded = $mock->getRecordedRequests();
        $this->assertCount(1, $recorded);
        $this->assertSame('POST', $recorded[0]['method']);
        $this->assertFalse($recorded[0]['options']['retry_non_idempotent']);

        $sent = json_decode($recorded[0]['options']['body'], true);
        $this->assertSame('11111111-2222-3333-4444-555555555555', $sent['correspondence_partner_guid']);
        $this->assertSame('Ablage ÄÖÜ', $sent['keywords']);
        $this->assertSame(4711, $sent['structure_items'][0]['document_file_id']);
        $this->assertSame('abschluss.pdf', $sent['structure_items'][0]['name']);
        $this->assertSame('1250,50', $sent['amount'], 'DocumentCreate expects the amount as text with a decimal comma.');
    }

    public function test_create_reads_id_from_location_when_body_is_empty(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', '/datev/api/dms/v2/documents', 201, '', [
            'Location' => 'https://127.0.0.1:58452/datev/api/dms/v2/documents/ffffffff-0000-1111-2222-333333333333',
        ]);

        $created = (new DocumentsEndpoint($mock))->create($this->newDocument());

        $this->assertNotNull($created);
        $this->assertSame('ffffffff-0000-1111-2222-333333333333', (string) $created->getID());
    }
}
