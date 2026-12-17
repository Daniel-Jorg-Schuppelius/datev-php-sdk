<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferEndpointTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Contracts;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Entities\ID;
use Closure;
use Datev\Contracts\Abstracts\API\Online\SmartTransfer\{DocumentsEndpointAbstract, LogsEndpointAbstract, NotificationsEndpointAbstract, UploadEndpointAbstract, UsersEndpointAbstract};
use Datev\Entities\Online\Common\Documents\BinaryDocument;
use Datev\Entities\Online\SmartTransfer\Documents\{DocumentContents, DocumentInfo, Documents};
use Datev\Entities\Online\SmartTransfer\Logs\{Log, Logs};
use Datev\Entities\Online\SmartTransfer\Notifications\{Notification, Notifications};
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use Datev\Entities\Online\SmartTransfer\Uploads\{DynamicDataOptions, DynamicDataResult};
use Datev\Entities\Online\SmartTransfer\Users\{User, Users};
use Datev\Enums\Online\{SmartTransferColumnDataType, SmartTransferDynamicDataType, SmartTransferProcessingType};
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Gemeinsamer Ablauf für smarttransfer:inbound und :outbound: Jede Operation aus
 * operations() wird gegen den MockClient ausgeführt und auf Methode, exakte URI,
 * X-API-Key, Request-Optionen und Antwortverarbeitung geprüft. Ohne Schlüssel darf
 * keine Operation einen Request absetzen.
 *
 * Ein Eintrag: [Aufruf(client, apiKey), Methode, URI, Antwort-Body, Auswertung(Ergebnis),
 * erwartete Auswertung, erwartete Optionen, Antwort-Header]. Multipart-Teile werden als
 * [Name, Inhalt, Dateiname] verglichen.
 */
abstract class SmartTransferEndpointTest extends OnlineEndpointTest {
    protected const API_KEY = 'st-key-0000-beispiel';

    /**
     * @return array<string, array<int, mixed>>
     */
    abstract public static function operations(): array;

    /**
     * @param array<string, mixed> $expectedOptions
     * @param array<string, string> $responseHeaders
     */
    #[DataProvider('operations')]
    public function test_operation(Closure $call, string $method, string $uri, mixed $responseBody, Closure $summary, mixed $expected, array $expectedOptions = [], array $responseHeaders = ['Content-Type' => 'application/json']): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        $this->registerMockResponse($method, (string) parse_url($uri, PHP_URL_PATH), 200, $responseBody, $responseHeaders);

        $result = $call($this->client, static::API_KEY);

        $requests = $this->mockClient?->getRecordedRequests() ?? [];
        $this->assertCount(1, $requests);
        $this->assertSame($method, $requests[0]['method']);
        $this->assertSame($uri, $requests[0]['uri']);
        $this->assertSame(static::API_KEY, $requests[0]['options']['headers']['X-API-Key']);

        foreach ($expectedOptions as $name => $value) {
            $actual = $requests[0]['options'][$name] ?? null;
            $this->assertSame($value, $name === 'multipart' && is_array($actual) ? self::parts($actual) : $actual, "Option {$name}");
        }

        $this->assertSame($expected, $summary($result));
    }

    #[DataProvider('operations')]
    public function test_nothing_is_sent_without_api_key(Closure $call, mixed ...$unused): void {
        if (!$this->isUsingMock()) {
            $this->markTestSkipped('Mock-only test');
        }

        try {
            $call($this->client, '');
            $this->fail('InvalidArgumentException erwartet');
        } catch (InvalidArgumentException) {
            $this->assertSame([], $this->mockClient?->getRecordedRequests());
        }
    }

    /**
     * Operationen, die beide Richtungen gleich anbieten.
     *
     * @param class-string<DocumentsEndpointAbstract> $documents
     * @param class-string<UploadEndpointAbstract> $upload
     * @param class-string<LogsEndpointAbstract> $logs
     * @param class-string<NotificationsEndpointAbstract> $notifications
     * @param class-string<UsersEndpointAbstract> $users
     * @return array<string, array<int, mixed>>
     */
    protected static function commonOperations(string $documents, string $upload, string $logs, string $notifications, string $users): array {
        $document = static fn (ApiClientInterface $client, string $key): DocumentsEndpointAbstract => new $documents($client, $key);
        $noBody = ['json' => null, 'body' => null, 'multipart' => null];

        $operations = [
            'document download as file' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->download(4711, 'xml'),
                'GET', 'Documents/4711?type=xml', '<Invoice/>',
                static fn (mixed $r): array => $r instanceof BinaryDocument ? [$r->content, $r->contentType, $r->filename] : [],
                ['<Invoice/>', 'application/xml', 'rechnung.xml'],
                ['headers' => ['X-API-Key' => static::API_KEY, 'Accept' => '*/*']],
                ['Content-Type' => 'application/xml', 'Content-Disposition' => 'attachment; filename="rechnung.xml"'],
            ],
            'document download as json' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->download(new ID(4711)),
                'GET', 'Documents/4711', ['value' => [['id' => 4711, 'status' => 'Delivered']]],
                static fn (mixed $r): array => $r instanceof Documents ? [$r->count(), $r->getFirstValue()?->getId(), $r->getFirstValue()?->getStatus()?->value] : [],
                [1, 4711, 'Delivered'],
            ],
            'document attachment' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->getAttachment(4711, 12),
                'GET', 'Documents/4711/attachments/12',
                [['id' => 12, 'messageId' => 4711, 'contentType' => 'application/pdf', 'pageIndex' => 0, 'original' => true, 'data' => 'JVBERi0xLjc=']],
                static fn (?DocumentContents $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getContentType(), $r?->getFirstValue()?->isOriginal(), $r?->getFirstValue()?->getData()],
                [12, 'application/pdf', true, 'JVBERi0xLjc='],
            ],
            'document types' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->getTypes(4711),
                'GET', 'Documents/4711/Types', ['pdf', 'xml'],
                static fn (array $r): array => $r,
                ['pdf', 'xml'],
            ],
            'document info' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->getInfo(4711),
                'GET', 'Documents/4711/Info',
                ['id' => 4711, 'type' => 'Invoice', 'status' => 'Delivered', 'amount' => 119.5, 'readyForAPI' => '2026-12-01T10:00:00Z', 'publicAttachmentIds' => [21, 22], 'publicAttachmentsCount' => 2, 'tags' => [['id' => 3, 'state' => 1]], 'sender' => ['name' => 'Beispiel Lieferant GmbH', 'isRegistered' => true]],
                static fn (?DocumentInfo $r): array => [$r?->getId(), $r?->getType()?->value, $r?->getStatus()?->value, $r?->getAmount(), $r?->getReadyForApi(), $r?->getPublicAttachmentIds(), $r?->getTags()?->getFirstValue()?->getState(), $r?->getSender()?->getName(), $r?->getSender()?->isRegistered()],
                [4711, 'Invoice', 'Delivered', 119.5, '2026-12-01T10:00:00Z', [21, 22], 1, 'Beispiel Lieferant GmbH', true],
            ],
            'private attachment upload' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->uploadPrivateAttachment(4711, 'Notiz', 'notiz.txt'),
                'POST', 'Documents/4711/PrivateAttachment', ['value' => [['id' => 4711, 'privateAttachmentCount' => 1]]],
                static fn (?Documents $r): array => [$r?->getFirstValue()?->getPrivateAttachmentCount()],
                [1],
                ['retry_non_idempotent' => false, 'multipart' => [['attachment', 'Notiz', 'notiz.txt']]],
            ],
            'private attachment delete' => [
                static fn (ApiClientInterface $c, string $k) => $document($c, $k)->deletePrivateAttachment(4711),
                'DELETE', 'Documents/4711/PrivateAttachment', ['value' => [['id' => 4711, 'privateAttachmentCount' => 0]]],
                static fn (?Documents $r): array => [$r?->getFirstValue()?->getPrivateAttachmentCount()],
                [0],
                $noBody,
            ],
            'dynamic data upload' => [
                static fn (ApiClientInterface $c, string $k) => (new $upload($c, $k))->uploadDynamicData('Empfaenger', [['contents' => "Nr;Name\n1;Beispiel GmbH", 'filename' => 'empfaenger.csv']], new DynamicDataOptions(
                    dynamicDataType: SmartTransferDynamicDataType::ReceiverData,
                    notificationEmail: 'import@example.com',
                    processingType: SmartTransferProcessingType::Update,
                    removeTopLines: 1,
                    removeLines: [3, 5],
                    delimiter: ';',
                    removeRepeatingHeaders: true,
                    insertColumns: [['index' => 0, 'name' => 'Quelle', 'value' => 'SDK']],
                    setColumnNames: ['Spalte1' => 'Kundennummer'],
                    setColumnDataTypes: ['Kundennummer' => SmartTransferColumnDataType::String],
                    setColumnKeys: [0],
                    multiLineCsv: false,
                    encoding: 'utf-8',
                )),
                'POST', 'Upload/DynamicData', ['tableName' => 'Empfaenger', 'clientId' => 7],
                static fn (?DynamicDataResult $r): array => [$r?->getTableName(), $r?->getClientId()],
                ['Empfaenger', 7],
                ['retry_non_idempotent' => false, 'multipart' => [
                    ['files', "Nr;Name\n1;Beispiel GmbH", 'empfaenger.csv'],
                    ['transformation.tableName', 'Empfaenger', null],
                    ['configuration.dynamicDataType', 'ReceiverData', null],
                    ['configuration.notificationEmail', 'import@example.com', null],
                    ['configuration.processingType', 'Update', null],
                    ['transformation.removeTopLines', '1', null],
                    ['transformation.removeLines', '3', null],
                    ['transformation.removeLines', '5', null],
                    ['transformation.delimiter', ';', null],
                    ['transformation.removeRepeatingHeaders', 'true', null],
                    ['transformation.setColumnKeys', '0', null],
                    ['transformation.multiLineCsv', 'false', null],
                    ['transformation.encoding', 'utf-8', null],
                    ['transformation.insertColumns[0].index', '0', null],
                    ['transformation.insertColumns[0].name', 'Quelle', null],
                    ['transformation.insertColumns[0].value', 'SDK', null],
                    ['transformation.setColumnNames[Spalte1]', 'Kundennummer', null],
                    ['transformation.setColumnDataTypes[Kundennummer]', 'String', null],
                ]],
            ],
            'logs search with every OData option' => [
                static fn (ApiClientInterface $c, string $k) => (new $logs($c, $k))->search(new ODataQuery(select: 'id,text', filter: 'severity ge 2', orderBy: 'created desc', top: 50, skip: 25, count: true)),
                'GET', 'Logs?%24select=id%2Ctext&%24filter=severity+ge+2&%24orderby=created+desc&%24top=50&%24skip=25&%24count=true',
                ['@odata.count' => 51, 'value' => [['id' => 5, 'severity' => 2, 'text' => 'Dokument empfangen']]],
                static fn (?Logs $r): array => [$r?->count(), $r?->getTotalCount(), $r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getText()],
                [1, 51, 5, 'Dokument empfangen'],
            ],
            'log' => [
                static fn (ApiClientInterface $c, string $k) => (new $logs($c, $k))->get(5, 'id,text'),
                'GET', 'Logs/5?%24select=id%2Ctext', ['id' => 5, 'text' => 'Dokument empfangen'],
                static fn (?Log $r): array => [$r?->getId(), $r?->getText()],
                [5, 'Dokument empfangen'],
            ],
            'notifications search' => [
                static fn (ApiClientInterface $c, string $k) => (new $notifications($c, $k))->search(),
                'GET', 'Notifications', ['value' => [['id' => 3, 'state' => 9, 'documentId' => 4711, 'receiverEmail' => 'empfang@example.com']]],
                static fn (?Notifications $r): array => [$r?->getTotalCount(), $r?->getFirstValue()?->getState(), $r?->getFirstValue()?->getDocumentId(), $r?->getFirstValue()?->getReceiverEmail()],
                [null, 9, 4711, 'empfang@example.com'],
            ],
            'notification' => [
                static fn (ApiClientInterface $c, string $k) => (new $notifications($c, $k))->get(new ID(3)),
                'GET', 'Notifications/3', ['id' => 3, 'state' => 2],
                static fn (?Notification $r): array => [$r?->getId(), $r?->getState()],
                [3, 2],
            ],
            'users search' => [
                static fn (ApiClientInterface $c, string $k) => (new $users($c, $k))->search(new ODataQuery(top: 10)),
                'GET', 'Users?%24top=10', ['value' => [['id' => 1, 'clientId' => 7, 'firstName' => 'Anna', 'lastName' => 'Beispiel', 'email' => 'anna@example.com']]],
                static fn (?Users $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getClientId(), $r?->getFirstValue()?->getEmail()],
                [1, 7, 'anna@example.com'],
            ],
            'user' => [
                static fn (ApiClientInterface $c, string $k) => (new $users($c, $k))->get(1),
                'GET', 'Users/1', ['id' => 1, 'lastName' => 'Beispiel'],
                static fn (?User $r): array => [$r?->getId(), $r?->getLastName()],
                [1, 'Beispiel'],
            ],
            'current user' => [
                static fn (ApiClientInterface $c, string $k) => (new $users($c, $k))->getCurrent('email'),
                'GET', 'Users/Current?%24select=email', ['email' => 'anna@example.com'],
                static fn (?User $r): array => [$r?->getEmail()],
                ['anna@example.com'],
            ],
        ];

        foreach (['release' => 'Release', 'markDeleted' => 'MarkDeleted', 'reprocess' => 'Reprocess', 'moveToAllbox' => 'MoveToAllbox', 'restoreFromAllbox' => 'RestoreFromAllbox'] as $method => $action) {
            $operations["document action {$action}"] = static::documentAction($documents, $method, $action);
        }

        return $operations;
    }

    /**
     * PUT /Documents/{id}/{Aktion} ohne Body; die Antwort ist eine Ganzzahl.
     *
     * @param class-string<DocumentsEndpointAbstract> $documents
     * @return array<int, mixed>
     */
    protected static function documentAction(string $documents, string $method, string $action): array {
        return [
            static fn (ApiClientInterface $c, string $k) => (new $documents($c, $k))->{$method}(4711),
            'PUT', "Documents/4711/{$action}", '4711',
            static fn (?int $r): ?int => $r,
            4711,
            ['json' => null, 'body' => null, 'multipart' => null],
            ['Content-Type' => 'text/plain'],
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $multipart
     * @return array<int, array{0: string, 1: string, 2: string|null}>
     */
    private static function parts(array $multipart): array {
        return array_map(static fn (array $part): array => [
            (string) $part['name'],
            (string) $part['contents'],
            $part['filename'] ?? null,
        ], $multipart);
    }
}
