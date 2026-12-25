<?php
/*
 * Created on   : Wed Jul 29 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientTransportTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\API;

use APIToolkit\API\Authentication\{BasicAuthentication, BearerAuthentication};
use APIToolkit\Entities\ID;
use APIToolkit\Exceptions\{ConflictException, ServiceUnavailableException};
use Datev\API\Desktop\Client as DesktopClient;
use Datev\API\Desktop\Endpoints\Accounting\{DebitorsEndpoint, PostingProposalsIncomingInvoicesBatchEndpoint};
use Datev\API\Desktop\Endpoints\Diagnostics\EchoEndpoint;
use Datev\API\Online\{Client as OnlineClient, OnlineService};
use Datev\API\Online\Endpoints\AccountingDocuments\DocumentsEndpoint;
use Datev\API\Online\Endpoints\HrExchange\AbsencesEndpoint;
use Datev\Entities\Accounting\Debitors\Debitors;
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\{Request, Response};
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Tests\Support\RecordingLogger;

/**
 * Deckt die Transportschicht ab, die die MockClient-basierten Endpoint-Tests
 * überspringen: Ziel-URL inklusive Basispfad, Auth- und Mandanten-Header der
 * tatsächlich abgesetzten Requests.
 */
class ClientTransportTest extends TestCase {
    private MockHandler $handler;

    protected function setUp(): void {
        parent::setUp();
        $this->handler = new MockHandler;
    }

    public function test_desktop_client_sends_basic_auth_to_the_local_api(): void {
        $this->handler->append(new Response(200, ['Content-Type' => 'application/json'], (string) json_encode([
            'message' => 'echo',
        ])));

        $client = new DesktopClient(
            new BasicAuthentication('user', 'secret'),
            'https://127.0.0.1:58452',
            null,
            false,
            false,
            $this->httpClient()
        );
        $client->setRequestInterval(0.0);
        (new EchoEndpoint($client))->get();

        $request = $this->lastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('https://127.0.0.1:58452/datev/api/diagnostics/v1/echo', (string) $request->getUri());
        $this->assertSame('Basic ' . base64_encode('user:secret'), $request->getHeaderLine('Authorization'));
    }

    public function test_online_client_prefixes_the_service_base_path_and_sends_client_id(): void {
        $this->handler->append(new Response(200, ['Content-Type' => 'application/json'], (string) json_encode([])));

        $service = OnlineService::AccountingClients;
        $client = new OnlineClient($service, new BearerAuthentication('access-token'), 'client-id-1', true, null, false, $this->httpClient());
        $client->setRequestInterval(0.0);
        $client->get('clients');

        $request = $this->lastRequest();
        $this->assertSame(
            $service->host() . $service->basePath(true) . '/clients',
            (string) $request->getUri()
        );
        $this->assertSame('Bearer access-token', $request->getHeaderLine('Authorization'));
        $this->assertSame('client-id-1', $request->getHeaderLine($service->clientIdHeader()));
    }

    public function test_online_client_leaves_absolute_urls_untouched(): void {
        $this->handler->append(new Response(200, [], '{}'));

        $client = new OnlineClient(OnlineService::AccountingClients, null, null, true, null, false, $this->httpClient());
        $client->setRequestInterval(0.0);
        // Location-Header aus einem Job-Response sind bereits vollständig.
        $client->get('https://accounting.api.datev.de/platform-sandbox/v2/jobs/4711');

        $this->assertSame(
            'https://accounting.api.datev.de/platform-sandbox/v2/jobs/4711',
            (string) $this->lastRequest()->getUri()
        );
    }

    public function test_desktop_client_verifies_certificates_unless_told_otherwise(): void {
        $verify = [];
        $respond = function (RequestInterface $request, array $options) use (&$verify): Response {
            $verify[] = $options['verify'];

            return new Response(200, [], '{"message":"echo"}');
        };
        $http = new HttpClient(['handler' => HandlerStack::create(new MockHandler([$respond, $respond, $respond]))]);
        $bundle = (string) tempnam(sys_get_temp_dir(), 'datev-ca');

        try {
            foreach ([
                new DesktopClient(httpClient: $http),
                new DesktopClient(httpClient: $http, caBundle: $bundle),
                new DesktopClient(verifySSL: false, httpClient: $http),
            ] as $client) {
                $client->setRequestInterval(0.0);
                (new EchoEndpoint($client))->get();
            }
        } finally {
            unlink($bundle);
        }

        $this->assertSame([true, $bundle, false], $verify);
    }

    public function test_certificate_failure_names_the_way_out(): void {
        $request = new Request('GET', 'https://127.0.0.1:58452/datev/api/diagnostics/v1/echo');
        $failure = new RequestException('cURL error 60: SSL certificate problem: self-signed certificate', $request);
        $this->handler->append($failure);
        $logger = new RecordingLogger;
        $client = new DesktopClient(null, 'https://127.0.0.1:58452', $logger, false, true, $this->httpClient());
        $client->setRequestInterval(0.0);

        try {
            $client->get('datev/api/diagnostics/v1/echo');
            $this->fail('Der Zertifikatsfehler muss beim Aufrufer ankommen.');
        } catch (RequestException $e) {
            $this->assertSame($failure, $e);
        }

        $this->assertStringContainsString('setCaBundle()', $logger->text());
        $this->assertStringContainsString('verifySSL: false', $logger->text());
    }

    /**
     * DATEV beantwortet Listen auch mit 409 samt Ergebnis je Satz; der Client meldet 409 als Ausnahme.
     */
    public function test_batch_conflict_returns_the_result_per_record(): void {
        $body = ['id' => 'b1', 'succeeded' => [['id' => '10000']], 'failed' => [['id' => '10001']]];
        $this->handler->append(
            new Response(409, ['Content-Type' => 'application/json;charset=utf-8'], (string) json_encode($body)),
            new Response(409, ['Content-Type' => 'application/json;charset=utf-8'], (string) json_encode($body)),
        );

        $debitors = new DebitorsEndpoint($this->desktopClient());
        $debitors->setClientId(new ID(1));
        $debitors->setFiscalYearId(new ID(20240101));
        $result = $debitors->updateBatch(new Debitors([['id' => '10000'], ['id' => '10001']]));
        $this->assertSame(1, $result?->getSucceeded()?->count());
        $this->assertSame(1, $result->getFailed()?->count());

        $invoices = new PostingProposalsIncomingInvoicesBatchEndpoint($this->desktopClient());
        $invoices->setClientId(new ID(1));
        $invoices->setFiscalYearId(new ID(20240101));
        $this->assertSame($body, $invoices->create([['x' => 1]]));
    }

    public function test_conflict_without_batch_result_stays_an_exception(): void {
        $this->handler->append(new Response(409, [], '{"error":"conflict"}'));
        $debitors = new DebitorsEndpoint($this->desktopClient());
        $debitors->setClientId(new ID(1));
        $debitors->setFiscalYearId(new ID(20240101));

        $this->expectException(ConflictException::class);
        $debitors->updateBatch(new Debitors([['id' => '10000']]));
    }

    /**
     * Der Beleg kann trotz 503 angekommen sein; ein zweiter PUT endete als Konflikt.
     */
    public function test_upload_with_id_is_sent_once(): void {
        $this->handler->append(new Response(503), new Response(201, [], '{}'));

        try {
            (new DocumentsEndpoint($this->onlineClient(), '455148-1'))->uploadWithId('11111111-2222-4333-8444-555555555555', 'pdf', 'rechnung.pdf');
            $this->fail('Der Fehler muss beim Aufrufer ankommen.');
        } catch (ServiceUnavailableException) {
            $this->assertCount(1, $this->handler);
        }
    }

    public function test_hr_exchange_job_is_started_once(): void {
        $this->handler->append(new Response(503), new Response(202, [], '{}'));
        $client = $this->onlineClient(OnlineService::HrExchange);
        $client->setRetryNonIdempotent(true);

        try {
            (new AbsencesEndpoint($client, '455148-1', '00001'))->deleteLug('4711');
            $this->fail('Der Fehler muss beim Aufrufer ankommen.');
        } catch (ServiceUnavailableException) {
            $this->assertCount(1, $this->handler);
        }
    }

    private function desktopClient(): DesktopClient {
        $client = new DesktopClient(httpClient: $this->httpClient());
        $client->setRequestInterval(0.0);

        return $client;
    }

    private function onlineClient(OnlineService $service = OnlineService::AccountingDocuments): OnlineClient {
        $client = new OnlineClient($service, httpClient: $this->httpClient());
        $client->setRequestInterval(0.0);

        return $client;
    }

    private function httpClient(): HttpClient {
        return new HttpClient(['handler' => HandlerStack::create($this->handler)]);
    }

    private function lastRequest(): RequestInterface {
        $request = $this->handler->getLastRequest();
        $this->assertNotNull($request);

        return $request;
    }
}
