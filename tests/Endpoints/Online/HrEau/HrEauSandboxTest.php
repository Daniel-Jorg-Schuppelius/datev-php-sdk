<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HrEauSandboxTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\HrEau;

use Datev\API\Online\{Client, OnlineService};
use Datev\API\Online\Endpoints\HrEau\{ClientsEndpoint, EauRequestsEndpoint};
use Datev\Entities\Online\Common\ConsultantClientNumber;
use Datev\Entities\Online\HrEau\EauRequests\EauRequest;
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * hr:eau-sandbox: dieselben Endpunkte wie hr:eau, nur mit eigenem Basispfad
 * (/v1-sandbox) und eigenem Client-ID-Header.
 */
class HrEauSandboxTest extends TestCase {
    private const CLIENT_ID = '1234567-12345';

    private const EAU_REQUEST_ID = 'c0ffee00-1111-2222-3333-444455556666';

    /**
     * @param Response[] $responses
     * @return array{Client, MockHandler}
     */
    private function sandboxClient(array $responses, bool $sandbox = false): array {
        $handler = new MockHandler($responses);
        $client = Client::forApiKey(OnlineService::HrEauSandbox, 'sandbox-app-id', '', $sandbox, null, false, new HttpClient(['handler' => HandlerStack::create($handler)]));
        $client->setRequestInterval(0.0);

        return [$client, $handler];
    }

    private function assertSandboxHeaders(?RequestInterface $request): void {
        $this->assertNotNull($request);
        $this->assertSame('sandbox-app-id', $request->getHeaderLine('X-Datev-Client-ID-sandbox'));
        $this->assertFalse($request->hasHeader('X-Datev-Client-ID'));
    }

    public function test_create_request_uses_the_sandbox_path_and_header(): void {
        $base = 'https://eau.api.datev.de/platform/v1-sandbox/clients/' . self::CLIENT_ID . '/employees/77/eau-requests';
        [$client, $handler] = $this->sandboxClient([new Response(201, ['location' => $base . '/' . self::EAU_REQUEST_ID])]);

        $location = (new EauRequestsEndpoint($client, new ConsultantClientNumber(1234567, 12345), '77'))
            ->create(new EauRequest(['source' => 'Beispiel-Lohn 1.0', 'start_work_incapacity' => '2026-12-14']));

        $request = $handler->getLastRequest();
        $this->assertSame('POST', $request?->getMethod());
        $this->assertSame($base, (string) $request->getUri());
        $this->assertSandboxHeaders($request);
        $this->assertSame('2026-12-14', json_decode((string) $request->getBody(), true)['start_work_incapacity']);
        $this->assertSame(self::EAU_REQUEST_ID, $location?->getJobId());
    }

    public function test_sandbox_environment_reads_and_cancels(): void {
        [$client, $handler] = $this->sandboxClient([
            new Response(200, ['Content-Type' => 'application/json'], '{"clientID":"' . self::CLIENT_ID . '"}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"source":"Beispiel-Lohn 1.0","feedbacks_from_health_insurance":[{"guid":"fb-1"}]}'),
            new Response(204),
        ], true);

        $clientId = (new ClientsEndpoint($client))->get(self::CLIENT_ID);
        $this->assertSame('https://eau.api.datev.de/platform-sandbox/v1-sandbox/clients/' . self::CLIENT_ID, (string) $handler->getLastRequest()?->getUri());
        $this->assertSandboxHeaders($handler->getLastRequest());
        $this->assertSame(self::CLIENT_ID, $clientId?->getClientID());

        $endpoint = new EauRequestsEndpoint($client, new ConsultantClientNumber(1234567, 12345), '77');
        $base = 'https://eau.api.datev.de/platform-sandbox/v1-sandbox/clients/' . self::CLIENT_ID . '/employees/77/eau-requests/' . self::EAU_REQUEST_ID;

        $feedback = $endpoint->getFeedbacks(self::EAU_REQUEST_ID);
        $this->assertSame($base . '/feedbacks', (string) $handler->getLastRequest()?->getUri());
        $this->assertSame('fb-1', $feedback?->getFeedbacksFromHealthInsurance()?->getFirstValue()?->getGuid());

        $endpoint->cancel(self::EAU_REQUEST_ID);
        $this->assertSame('DELETE', $handler->getLastRequest()?->getMethod());
        $this->assertSame($base, (string) $handler->getLastRequest()->getUri());
        $this->assertSandboxHeaders($handler->getLastRequest());
    }
}
