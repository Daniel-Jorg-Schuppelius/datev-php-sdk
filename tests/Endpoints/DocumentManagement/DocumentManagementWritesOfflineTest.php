<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentManagementWritesOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\DocumentManagement;

use APIToolkit\Entities\ID;
use Closure;
use Datev\API\Desktop\Endpoints\DocumentManagement\{DocumentStatesEndpoint, DocumentsEndpoint, IndividualReferences1Endpoint, IndividualReferences2Endpoint, StructureItemsEndpoint};
use Datev\Contracts\Abstracts\API\IndividualReferencesAbstract;
use Datev\Entities\DocumentManagement\Documents\DocumentID;
use Datev\Entities\DocumentManagement\Documents\States\DocumentState;
use Datev\Entities\DocumentManagement\Documents\Updates\DocumentUpdate;
use Datev\Entities\DocumentManagement\IndividualReferences\IndividualReference;
use Datev\Entities\DocumentManagement\StructureItems\StructureItem;
use Datev\Entities\DocumentManagement\StructureItems\Updates\StructureItemUpdate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

class DocumentManagementWritesOfflineTest extends TestCase {
    private const BASE = '/datev/api/dms/v2';
    private const DOCUMENT = 'aaaabbbb-cccc-dddd-eeee-ffff00001111';

    public function test_update_document_puts_path_id_and_comma_amount(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('PUT', self::BASE . '/documents/' . self::DOCUMENT, 204, '');

        $updated = (new DocumentsEndpoint($mock))->update(new ID(self::DOCUMENT), new DocumentUpdate([
            'description' => 'Eingangsrechnung Bürobedarf',
            'amount' => 150.95,
            'state' => ['id' => '5'],
            'revision_comment' => 'Status auf erledigt gesetzt',
        ]));

        $this->assertTrue($updated);
        $request = $mock->getRecordedRequests()[0];
        $this->assertSame('PUT', $request['method']);
        $this->assertSame(self::DOCUMENT, $request['options']['json']['id']);
        $this->assertSame('150,95', $request['options']['json']['amount']);
        $this->assertSame(['id' => '5'], $request['options']['json']['state']);
        $this->assertSame('Status auf erledigt gesetzt', $request['options']['json']['revision_comment']);
    }

    public function test_delete_document_moves_it_to_the_bin(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('DELETE', self::BASE . '/documents/' . self::DOCUMENT, 204, '');

        $this->assertTrue((new DocumentsEndpoint($mock))->delete(new ID(self::DOCUMENT)));
        $this->assertSame(self::BASE . '/documents/' . self::DOCUMENT, $mock->getRecordedRequests()[0]['uri']);
    }

    public function test_search_sends_include_as_repeated_key(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('GET', self::BASE . '/documents', 200, []);

        (new DocumentsEndpoint($mock))->search(['include' => ['inactiveCP', 'deletedDocuments'], 'top' => 5]);

        $this->assertSame(self::BASE . '/documents?include=inactiveCP&include=deletedDocuments&top=5', $mock->getRecordedRequests()[0]['uri']);
    }

    public function test_create_structure_item_posts_once_with_insert_position(): void {
        $uri = self::BASE . '/documents/' . self::DOCUMENT . '/structure-items';
        $mock = new MockClient;
        $mock->registerMockResponse('POST', $uri, 200, ['id' => 976058, 'name' => 'beleg.pdf', 'type' => 1, 'counter' => 2]);

        $item = (new StructureItemsEndpoint($mock, null, new DocumentID(self::DOCUMENT)))
            ->create(new StructureItem(['id' => 1, 'name' => 'beleg.pdf', 'type' => 1, 'document_file_id' => 1489]), 'last');

        $this->assertNotNull($item);
        $this->assertSame(2, $item->getCounter());

        $request = $mock->getRecordedRequests()[0];
        $this->assertSame($uri . '?insertposition=last', $request['uri']);
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $this->assertArrayNotHasKey('id', $request['options']['json']);
        $this->assertSame(1489, $request['options']['json']['document_file_id']);
    }

    public function test_update_structure_item_sends_integer_id(): void {
        $uri = self::BASE . '/documents/' . self::DOCUMENT . '/structure-items/976058';
        $mock = new MockClient;
        $mock->registerMockResponse('PUT', $uri, 204, '');

        $updated = (new StructureItemsEndpoint($mock, null, new DocumentID(self::DOCUMENT)))
            ->update(new ID('976058'), new StructureItemUpdate(['name' => 'beleg-neu.pdf', 'revision_comment' => 'Datei ersetzt']));

        $this->assertTrue($updated);
        $this->assertSame(976058, $mock->getRecordedRequests()[0]['options']['json']['id']);
        $this->assertSame('beleg-neu.pdf', $mock->getRecordedRequests()[0]['options']['json']['name']);
    }

    public function test_create_document_state_posts_once(): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . '/documentstates', 200, ['id' => '12', 'name' => 'geprüft']);

        $state = (new DocumentStatesEndpoint($mock))->create(new DocumentState(['id' => '1', 'name' => 'geprüft', 'valid_document_classes' => [1, 3]]));

        $this->assertNotNull($state);
        $this->assertSame('12', $state->getID()?->toString());

        $request = $mock->getRecordedRequests()[0];
        $this->assertFalse($request['options']['retry_non_idempotent']);
        $this->assertSame(['name' => 'geprüft', 'valid_document_classes' => [1, 3]], $request['options']['json']);
    }

    /**
     * @return array<string, array{string, Closure(MockClient): IndividualReferencesAbstract, array<int|string, mixed>}>
     */
    public static function individualReferences(): array {
        $created = ['id' => '7', 'name' => 'Projekt Nord'];

        return [
            'references 1, list answer' => ['/individual-references1', fn (MockClient $m) => new IndividualReferences1Endpoint($m), [$created]],
            'references 2, list answer' => ['/individual-references2', fn (MockClient $m) => new IndividualReferences2Endpoint($m), [$created]],
            'references 1, object answer' => ['/individual-references1', fn (MockClient $m) => new IndividualReferences1Endpoint($m), $created],
        ];
    }

    /**
     * @param Closure(MockClient): IndividualReferencesAbstract $endpoint
     * @param array<int|string, mixed> $answer
     */
    #[DataProvider('individualReferences')]
    public function test_individual_reference_writes(string $path, Closure $endpoint, array $answer): void {
        $mock = new MockClient;
        $mock->registerMockResponse('POST', self::BASE . $path, 200, $answer);
        $mock->registerMockResponse('PUT', self::BASE . $path . '/7', 204, '');
        $mock->registerMockResponse('DELETE', self::BASE . $path . '/7', 204, '');

        $references = $endpoint($mock);
        $created = $references->create(new IndividualReference(['id' => '99', 'name' => 'Projekt Nord']));

        $this->assertNotNull($created);
        $this->assertSame('7', $created->getID()?->toString());
        $this->assertTrue($references->update(new ID('7'), new IndividualReference(['name' => 'Projekt Süd'])));
        $this->assertTrue($references->delete(new ID('7')));

        [$post, $put, $delete] = $mock->getRecordedRequests();
        $this->assertFalse($post['options']['retry_non_idempotent']);
        $this->assertSame(['name' => 'Projekt Nord'], $post['options']['json']);
        $this->assertSame(['id' => '7', 'name' => 'Projekt Süd'], $put['options']['json']);
        $this->assertSame('DELETE', $delete['method']);
        $this->assertSame(self::BASE . $path . '/7', $delete['uri']);
    }
}
