<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferInboundEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\SmartTransferInbound;

use APIToolkit\API\Authentication\BearerAuthentication;
use APIToolkit\Contracts\Abstracts\API\{ClientAbstract, EndpointAbstract as APIEndpointAbstract};
use APIToolkit\Contracts\Abstracts\{NamedEntity, NamedValues};
use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use APIToolkit\Exceptions\ApiException;
use DateTimeImmutable;
use Datev\API\Online\{Client as OnlineClient, OnlineService};
use Datev\API\Online\Endpoints\SmartTransferInbound\{DocumentsEndpoint, InboxEndpoint, LogsEndpoint, NotificationsEndpoint, PolandEndpoint, SerbiaEndpoint, UploadEndpoint, UsersEndpoint, WorkflowEndpoint};
use Datev\Entities\Online\SmartTransfer\Documents\Documents;
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use Datev\Entities\Online\SmartTransfer\Serbia\{SerbiaAction, SerbiaActions, SerbiaDocuments};
use Datev\Entities\Online\SmartTransferInbound\Poland\KsefInboundDetails;
use Datev\Entities\Online\SmartTransferInbound\Workflow\{Table, TableDefinitions, WorkflowState, WorkflowTransition, WorkflowTransitions};
use ERRORToolkit\LoggerRegistry;
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use InvalidArgumentException;
use Psr\Log\AbstractLogger;
use ReflectionProperty;
use Stringable;
use Tests\Contracts\SmartTransferEndpointTest;
use Tests\TestAPIClientFactory;

class SmartTransferInboundEndpointsTest extends SmartTransferEndpointTest {
    protected function getService(): OnlineService {
        return OnlineService::SmartTransferInbound;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function operations(): array {
        $operations = self::commonOperations(DocumentsEndpoint::class, UploadEndpoint::class, LogsEndpoint::class, NotificationsEndpoint::class, UsersEndpoint::class) + [
            'inbox search' => [
                static fn (ApiClientInterface $c, string $k) => (new InboxEndpoint($c, $k))->search(new ODataQuery(filter: 'id gt 445566', orderBy: 'id desc', top: 50)),
                'GET', 'Documents/Inbox?%24filter=id+gt+445566&%24orderby=id+desc&%24top=50',
                ['@odata.count' => 2, 'value' => [['id' => 445567, 'type' => 'Invoice', 'status' => 'Ready', 'amount' => 119.5, 'isDuplicate' => false, 'sender' => ['name' => 'Beispiel Lieferant GmbH']]]],
                static fn (?Documents $r): array => [$r?->count(), $r?->getTotalCount(), $r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getType()?->value, $r?->getFirstValue()?->getStatus()?->value, $r?->getFirstValue()?->getAmount(), $r?->getFirstValue()?->getSender()?->getName()],
                [1, 2, 445567, 'Invoice', 'Ready', 119.5, 'Beispiel Lieferant GmbH'],
            ],
            'inbox upload' => [
                static fn (ApiClientInterface $c, string $k) => (new InboxEndpoint($c, $k))->upload('%PDF-1.7', 'rechnung.pdf'),
                'POST', 'Documents/Inbox', '4711',
                static fn (?int $r): ?int => $r,
                4711,
                ['retry_non_idempotent' => false, 'multipart' => [['upload', '%PDF-1.7', 'rechnung.pdf']]],
                ['Content-Type' => 'application/json'],
            ],
            'waiting documents info' => [
                static fn (ApiClientInterface $c, string $k) => (new InboxEndpoint($c, $k))->getWaitingDocumentsInfo(),
                'GET', 'Documents/Inbox/WaitingDocuments/Info', ['value' => [['id' => 4711], ['id' => 4712]]],
                static fn (?Documents $r): array => $r?->pluck('id') ?? [],
                [4711, 4712],
            ],
            'waiting document ids as list' => [
                static fn (ApiClientInterface $c, string $k) => (new InboxEndpoint($c, $k))->getWaitingDocumentIds(),
                'GET', 'Documents/Inbox/WaitingDocuments/Ids', [4711, 4712],
                static fn (array $r): array => $r,
                [4711, 4712],
            ],
            'waiting document ids as documents' => [
                static fn (ApiClientInterface $c, string $k) => (new InboxEndpoint($c, $k))->getWaitingDocumentIds(),
                'GET', 'Documents/Inbox/WaitingDocuments/Ids', ['value' => [['id' => 4711], ['id' => 4712]]],
                static fn (array $r): array => $r,
                [4711, 4712],
            ],
            'commit inbox download' => [
                static fn (ApiClientInterface $c, string $k) => (new InboxEndpoint($c, $k))->commitDownload([4711, 4712]),
                'POST', 'Documents/CommitInboxDownload', ['value' => [['id' => 4711], ['id' => 4712]]],
                static fn (?Documents $r): ?int => $r?->count(),
                2,
                ['json' => [4711, 4712], 'retry_non_idempotent' => false],
            ],
            'poland received' => [
                static fn (ApiClientInterface $c, string $k) => (new PolandEndpoint($c, $k))->getReceived(4711),
                'GET', 'Gov/Poland/Documents/received/4711',
                ['kSefNumber' => '1111111111-20261201-0000AB-CD', 'kSerNumberAssignmentDate' => '2026-12-01T10:00:00Z', 'upo' => 'PFVQTy8+'],
                static fn (?KsefInboundDetails $r): array => [$r?->getKsefNumber(), $r?->getKsefNumberAssignmentDate(), $r?->getUpo()],
                ['1111111111-20261201-0000AB-CD', '2026-12-01T10:00:00Z', 'PFVQTy8+'],
            ],
            'serbia received since' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->getReceived(new DateTimeImmutable('2026-12-01T00:00:00+01:00'), 'RE-0815'),
                'GET', 'Gov/Serbia/Documents/Received?modified=2026-12-01T00%3A00%3A00%2B01%3A00&matchField=RE-0815',
                [['id' => 9, 'type' => 'Invoice', 'status' => 'WaitingForApproval', 'invoiceId' => 'SEF-0001', 'invoiceState' => 'Seen']],
                static fn (?SerbiaDocuments $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getStatus()?->value, $r?->getFirstValue()?->getInvoiceId(), $r?->getFirstValue()?->getInvoiceState()],
                [9, 'WaitingForApproval', 'SEF-0001', 'Seen'],
            ],
            'serbia received' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->getReceived(),
                'GET', 'Gov/Serbia/Documents/Received', [],
                static fn (?SerbiaDocuments $r): ?int => $r?->count(),
                0,
            ],
            'serbia approve' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->approve(self::serbiaActions()),
                'POST', 'Gov/Serbia/Documents/Approve', [['id' => 9, 'comment' => 'Geprüft und freigegeben']],
                static fn (?SerbiaActions $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getComment()],
                [9, 'Geprüft und freigegeben'],
                ['json' => [['id' => 9, 'comment' => 'Geprüft und freigegeben']], 'retry_non_idempotent' => false],
            ],
            'serbia reject' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->reject(self::serbiaActions()),
                'POST', 'Gov/Serbia/Documents/Reject', [['id' => 9, 'comment' => 'Geprüft und freigegeben']],
                static fn (?SerbiaActions $r): ?int => $r?->count(),
                1,
                ['json' => [['id' => 9, 'comment' => 'Geprüft und freigegeben']], 'retry_non_idempotent' => false],
            ],
            'workflow state' => [
                static fn (ApiClientInterface $c, string $k) => (new WorkflowEndpoint($c, $k))->getState(4711),
                'GET', 'Workflow/Inbound/4711/State', ['workflow' => 'Rechnungseingang', 'state' => 'Pruefung'],
                static fn (?WorkflowState $r): array => [$r?->getWorkflow(), $r?->getState()],
                ['Rechnungseingang', 'Pruefung'],
            ],
            'workflow transitions' => [
                static fn (ApiClientInterface $c, string $k) => (new WorkflowEndpoint($c, $k))->getTransitions(4711),
                'GET', 'Workflow/Inbound/4711/State/Transitions', [['documentId' => 4711, 'workflow' => 'Rechnungseingang', 'transition' => 'Freigeben']],
                static fn (?WorkflowTransitions $r): array => [$r?->getFirstValue()?->getDocumentId(), $r?->getFirstValue()?->getTransition()],
                [4711, 'Freigeben'],
            ],
            'workflow transition' => [
                static fn (ApiClientInterface $c, string $k) => (new WorkflowEndpoint($c, $k))->transition(4711, new WorkflowTransition(['documentId' => 4711, 'workflow' => 'Rechnungseingang', 'transition' => 'Freigeben'])),
                'POST', 'Workflow/4711/Inbound/State/Transition', ['workflow' => 'Rechnungseingang', 'state' => 'Freigegeben'],
                static fn (?WorkflowState $r): ?string => $r?->getState(),
                'Freigegeben',
                ['json' => ['documentId' => 4711, 'workflow' => 'Rechnungseingang', 'transition' => 'Freigeben'], 'retry_non_idempotent' => false],
            ],
            'workflow tables' => [
                static fn (ApiClientInterface $c, string $k) => (new WorkflowEndpoint($c, $k))->getTables('Eingang Nord'),
                'GET', 'Workflow/Eingang%20Nord/Tables', [['name' => 'Positionen', 'columns' => [['name' => 'Menge'], ['name' => 'Preis']]]],
                static fn (?TableDefinitions $r): array => [$r?->getFirstValue()?->getName(), $r?->getFirstValue()?->getColumns()?->pluck('name')],
                ['Positionen', ['Menge', 'Preis']],
            ],
            'workflow table contents' => [
                static fn (ApiClientInterface $c, string $k) => (new WorkflowEndpoint($c, $k))->getTableContents(4711, 'Positionen'),
                'GET', 'Workflow/4711/Tables/Positionen/Contents', ['name' => 'Positionen', 'columns' => [['name' => 'Menge']], 'rows' => [['cells' => [['value' => '2']]]]],
                static fn (?Table $r): array => [$r?->getName(), $r?->getColumns()?->count(), $r?->getRows()?->getFirstValue()?->getCells()?->getFirstValue()?->getValue()],
                ['Positionen', 1, '2'],
            ],
        ];

        foreach (['unlockCapturing' => 'UnlockCapturing', 'disableAutomatedAccounting' => 'DisableAutomatedAccounting', 'deleteInbound' => 'DeleteInbound', 'reprocessInbound' => 'ReprocessInbound', 'releaseInbound' => 'ReleaseInbound', 'resetErrorInbox' => 'ResetErrorInbox'] as $method => $action) {
            $operations["document action {$action}"] = self::documentAction(DocumentsEndpoint::class, $method, $action);
        }

        return $operations;
    }

    private static function serbiaActions(): SerbiaActions {
        return new SerbiaActions([new SerbiaAction(['id' => 9, 'comment' => 'Geprüft und freigegeben'])]);
    }

    public function test_api_key_can_be_set_later(): void {
        $this->registerMockResponse('GET', 'Users/Current', 200, ['id' => 1]);

        $endpoint = new UsersEndpoint($this->client);
        $endpoint->setApiKey(self::API_KEY);

        $this->assertSame(1, $endpoint->getCurrent()?->getId());
    }

    public function test_required_values_are_checked_before_sending(): void {
        $calls = [
            fn () => (new LogsEndpoint($this->client, self::API_KEY))->get(),
            fn () => (new WorkflowEndpoint($this->client, self::API_KEY))->getTables(''),
            fn () => (new UploadEndpoint($this->client, self::API_KEY))->uploadDynamicData('', []),
        ];

        foreach ($calls as $call) {
            try {
                $call();
                $this->fail('InvalidArgumentException erwartet');
            } catch (InvalidArgumentException) {
                $this->assertSame([], $this->mockClient?->getRecordedRequests() ?? []);
            }
        }
    }

    /**
     * Echter Online-Client: der Schlüssel geht als Header hinaus, taucht aber in keinem
     * Logeintrag auf – auch nicht bei einer Fehlerantwort.
     */
    public function test_api_key_reaches_the_service_but_never_the_log(): void {
        $secret = 'st-secret-0042-beispiel';
        $logger = new class extends AbstractLogger {
            /** @var array<int, array{message: string, context: array<mixed>}> */
            public array $records = [];

            public function log($level, string|Stringable $message, array $context = []): void {
                $this->records[] = ['message' => (string) $message, 'context' => $context];
            }
        };

        // Jede Klasse mit ErrorLog-Trait führt einen eigenen statischen Logger.
        $properties = array_map(static fn (string $class): ReflectionProperty => new ReflectionProperty($class, 'logger'), [ClientAbstract::class, APIEndpointAbstract::class, ApiException::class, NamedEntity::class, NamedValues::class]);
        $previous = array_map(static fn (ReflectionProperty $property): mixed => $property->getValue(), $properties);
        array_walk($properties, static fn (ReflectionProperty $property) => $property->setValue(null, $logger));
        LoggerRegistry::setLogger($logger);

        $handler = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"value":[]}'),
            new Response(404, ['Content-Type' => 'application/json'], '{"title":"Not Found"}'),
        ]);

        try {
            $client = new OnlineClient(OnlineService::SmartTransferInbound, new BearerAuthentication('access-token-beispiel'), 'client-id-1', true, null, false, new HttpClient(['handler' => HandlerStack::create($handler)]));
            $client->setRequestInterval(0.0);
            $inbox = new InboxEndpoint($client, $secret);

            $inbox->search(new ODataQuery(top: 5));
            $request = $handler->getLastRequest();
            $this->assertNotNull($request);
            $this->assertSame('https://b4value-smarttransfer-inbound.api.datev.de/platform-sandbox/v1.2/Documents/Inbox?%24top=5', (string) $request->getUri());
            $this->assertSame($secret, $request->getHeaderLine('X-API-Key'));

            try {
                $inbox->getWaitingDocumentsInfo();
                $this->fail('ApiException erwartet');
            } catch (ApiException) {
            }
        } finally {
            foreach ($properties as $index => $property) {
                $property->setValue(null, $previous[$index]);
            }
            LoggerRegistry::setLogger(TestAPIClientFactory::getLogger());
        }

        $sent = array_values(array_filter($logger->records, static fn (array $record): bool => str_starts_with($record['message'], 'Sending GET request')));
        $this->assertCount(2, $sent);
        foreach ($sent as $record) {
            $this->assertSame('[redacted]', $record['context']['headers']['X-API-Key'] ?? null);
        }
        $this->assertStringNotContainsString($secret, (string) json_encode($logger->records));
    }
}
