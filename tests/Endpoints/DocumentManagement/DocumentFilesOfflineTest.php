<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DocumentFilesOfflineTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\DocumentManagement;

use APIToolkit\Entities\ID;
use APIToolkit\Exceptions\ApiException;
use Datev\API\Desktop\Endpoints\DocumentManagement\DocumentFilesEndpoint;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

final class DocumentFilesOfflineTest extends TestCase {
    private const BASE = '/datev/api/dms/v2/document-files';

    public function test_file_content_zero_is_a_file(): void {
        $mock = (new MockClient)->registerMockResponse('GET', self::BASE . '/7', 200, '0', []);

        $this->assertSame('0', (new DocumentFilesEndpoint($mock))->getFileById('7'));
    }

    public function test_file_is_available_as_stream(): void {
        $mock = (new MockClient)->registerMockResponse('GET', self::BASE . '/7', 200, '%PDF', []);

        $this->assertSame('%PDF', (string) (new DocumentFilesEndpoint($mock))->getFileStream(new ID(7)));
        $this->assertSame('application/octet-stream', $mock->getRecordedRequests()[0]['options']['headers']['Accept']);
    }

    public function test_missing_file_is_no_stream(): void {
        $this->expectException(ApiException::class);

        (new DocumentFilesEndpoint(new MockClient))->getFileStream('7');
    }

    public function test_upload_accepts_a_stream_and_returns_the_file(): void {
        $mock = (new MockClient)->registerMockResponse('POST', self::BASE, 200, ['id' => 4711]);

        $this->assertSame('4711', (new DocumentFilesEndpoint($mock))->upload(Utils::streamFor('%PDF'))?->getID());
        $this->assertFalse($mock->getRecordedRequests()[0]['options']['retry_non_idempotent']);
    }

    #[DataProvider('unusableAnswers')]
    public function test_upload_never_reports_a_failed_answer_as_file(int $status, string $body): void {
        $mock = (new MockClient)->registerMockResponse('POST', self::BASE, $status, $body);

        $this->expectException(ApiException::class);
        (new DocumentFilesEndpoint($mock))->upload('%PDF');
    }

    /**
     * @return array<string, array{0: int, 1: string}>
     */
    public static function unusableAnswers(): array {
        return [
            'Fehlerstatus' => [404, '{"error":"x"}'],
            'Umleitung ohne Datei' => [302, ''],
            'HTML statt JSON' => [200, '<html></html>'],
        ];
    }
}
