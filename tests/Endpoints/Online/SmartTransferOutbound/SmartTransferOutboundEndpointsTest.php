<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferOutboundEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\SmartTransferOutbound;

use APIToolkit\Contracts\Interfaces\API\ApiClientInterface;
use Datev\API\Online\Endpoints\SmartTransferOutbound\{DocumentsEndpoint, LogsEndpoint, NotificationsEndpoint, OutboxEndpoint, PolandEndpoint, SentboxEndpoint, SerbiaEndpoint, UploadEndpoint, UsersEndpoint};
use Datev\API\Online\OnlineService;
use Datev\Entities\Online\SmartTransfer\Documents\Documents;
use Datev\Entities\Online\SmartTransfer\ODataQuery;
use Datev\Entities\Online\SmartTransfer\Serbia\{SerbiaAction, SerbiaActions, SerbiaDocuments};
use Datev\Entities\Online\SmartTransferOutbound\Poland\KsefOutboundDetails;
use Tests\Contracts\SmartTransferEndpointTest;

class SmartTransferOutboundEndpointsTest extends SmartTransferEndpointTest {
    protected function getService(): OnlineService {
        return OnlineService::SmartTransferOutbound;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function operations(): array {
        $operations = self::commonOperations(DocumentsEndpoint::class, UploadEndpoint::class, LogsEndpoint::class, NotificationsEndpoint::class, UsersEndpoint::class) + [
            'outbox search' => [
                static fn (ApiClientInterface $c, string $k) => (new OutboxEndpoint($c, $k))->search(new ODataQuery(filter: "status eq 'Ready'", top: 20)),
                'GET', 'Documents/Outbox?%24filter=status+eq+%27Ready%27&%24top=20',
                ['value' => [['id' => 4711, 'status' => 'Ready', 'receiver' => ['name' => 'Muster Handel KG', 'eMail' => 'rechnung@example.com']]]],
                static fn (?Documents $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getStatus()?->value, $r?->getFirstValue()?->getReceiver()?->getEmail()],
                [4711, 'Ready', 'rechnung@example.com'],
            ],
            'outbox upload' => [
                static fn (ApiClientInterface $c, string $k) => (new OutboxEndpoint($c, $k))->upload([
                    ['contents' => '<Invoice/>', 'filename' => 'rechnung.xml'],
                    ['contents' => '%PDF-1.7', 'filename' => 'rechnung.pdf'],
                ]),
                'POST', 'Documents/Outbox', '4711',
                static fn (?int $r): ?int => $r,
                4711,
                ['retry_non_idempotent' => false, 'multipart' => [['files', '<Invoice/>', 'rechnung.xml'], ['files', '%PDF-1.7', 'rechnung.pdf']]],
            ],
            'sentbox search' => [
                static fn (ApiClientInterface $c, string $k) => (new SentboxEndpoint($c, $k))->search(new ODataQuery(select: 'id,status', count: true)),
                'GET', 'Documents/Sentbox?%24select=id%2Cstatus&%24count=true',
                ['@odata.count' => 1, 'value' => [['id' => 4711, 'status' => 'Delivered', 'archived' => true]]],
                static fn (?Documents $r): array => [$r?->getTotalCount(), $r?->getFirstValue()?->getStatus()?->value, $r?->getFirstValue()?->isArchived()],
                [1, 'Delivered', true],
            ],
            'sentbox search without query' => [
                static fn (ApiClientInterface $c, string $k) => (new SentboxEndpoint($c, $k))->search(),
                'GET', 'Documents/Sentbox', ['value' => []],
                static fn (?Documents $r): ?int => $r?->count(),
                0,
            ],
            'public attachment upload' => [
                static fn (ApiClientInterface $c, string $k) => (new DocumentsEndpoint($c, $k))->uploadPublicAttachment(4711, '%PDF-1.7', 'lieferschein.pdf'),
                'POST', 'Documents/4711/PublicAttachment', '31',
                static fn (?int $r): ?int => $r,
                31,
                ['retry_non_idempotent' => false, 'multipart' => [['attachment', '%PDF-1.7', 'lieferschein.pdf']]],
                ['Content-Type' => 'text/plain'],
            ],
            'public attachment delete' => [
                static fn (ApiClientInterface $c, string $k) => (new DocumentsEndpoint($c, $k))->deletePublicAttachment(4711),
                'DELETE', 'Documents/4711/PublicAttachment', ['value' => [['id' => 4711, 'attachmentCount' => 0]]],
                static fn (?Documents $r): ?int => $r?->getFirstValue()?->getAttachmentCount(),
                0,
                ['json' => null, 'body' => null, 'multipart' => null],
            ],
            'business partners import' => [
                static fn (ApiClientInterface $c, string $k) => (new UploadEndpoint($c, $k))->uploadBusinessPartners("Nr;Name\n1;Muster Handel KG", 'partner.csv'),
                'POST', 'Upload/BusinessPartnersImport', '',
                static fn (bool $r): bool => $r,
                true,
                ['retry_non_idempotent' => false, 'multipart' => [['file', "Nr;Name\n1;Muster Handel KG", 'partner.csv']]],
            ],
            'poland sent' => [
                static fn (ApiClientInterface $c, string $k) => (new PolandEndpoint($c, $k))->getSent(4711),
                'GET', 'Gov/Poland/Documents/sent/4711',
                ['kSeFNumber' => '2222222222-20261201-0000EF-01', 'kSeFNumberAssignmentDate' => '2026-12-01T11:00:00Z', 'upo' => 'PFVQTy8+'],
                static fn (?KsefOutboundDetails $r): array => [$r?->getKsefNumber(), $r?->getKsefNumberAssignmentDate(), $r?->getUpo()],
                ['2222222222-20261201-0000EF-01', '2026-12-01T11:00:00Z', 'PFVQTy8+'],
            ],
            'serbia sent' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->getSent(null, 'RE-1'),
                'GET', 'Gov/Serbia/Documents/Sent?matchField=RE-1',
                [['id' => 10, 'status' => 'Delivered', 'invoiceId' => 'SEF-0002', 'matchField' => 'RE-1']],
                static fn (?SerbiaDocuments $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getInvoiceId(), $r?->getFirstValue()?->getMatchField()],
                [10, 'SEF-0002', 'RE-1'],
            ],
            'serbia sent since date' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->getSent('2026-12-01'),
                'GET', 'Gov/Serbia/Documents/Sent?modified=2026-12-01', [],
                static fn (?SerbiaDocuments $r): ?int => $r?->count(),
                0,
            ],
            'serbia reject' => [
                static fn (ApiClientInterface $c, string $k) => (new SerbiaEndpoint($c, $k))->reject(new SerbiaActions([new SerbiaAction(['id' => 10, 'comment' => 'Falscher Empfänger'])])),
                'POST', 'Gov/Serbia/Documents/Sent', [['id' => 10, 'comment' => 'Falscher Empfänger']],
                static fn (?SerbiaActions $r): array => [$r?->getFirstValue()?->getId(), $r?->getFirstValue()?->getComment()],
                [10, 'Falscher Empfänger'],
                ['json' => [['id' => 10, 'comment' => 'Falscher Empfänger']], 'retry_non_idempotent' => false],
            ],
        ];

        foreach (['hold' => 'Hold', 'send' => 'Send', 'resetValidationError' => 'ResetValidationError'] as $method => $action) {
            $operations["document action {$action}"] = self::documentAction(DocumentsEndpoint::class, $method, $action);
        }

        return $operations;
    }
}
