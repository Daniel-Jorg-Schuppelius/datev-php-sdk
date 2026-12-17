<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : HrHealthEndpointsTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Endpoints\Online\HrHealth;

use Datev\API\Online\{Client, OnlineService};
use Datev\API\Online\Endpoints\HrDocumentsHealth\HealthEndpoint as HrDocumentsHealthEndpoint;
use Datev\API\Online\Endpoints\HrExchangeHealth\HealthEndpoint as HrExchangeHealthEndpoint;
use Datev\API\Online\Endpoints\HrFilesHealth\HealthEndpoint as HrFilesHealthEndpoint;
use Datev\Contracts\Abstracts\API\Online\HealthEndpointAbstract;
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Mocks\MockClient;

/**
 * Health-APIs von hr:documents, hr:exchange und hr:files: Pfad, Basispfad je Dienst
 * und Auswertung der Actuator-Antwort.
 */
class HrHealthEndpointsTest extends TestCase {
    /**
     * @return array<string, array{OnlineService, class-string<HealthEndpointAbstract>, string}>
     */
    public static function services(): array {
        return [
            'hr-documents' => [OnlineService::HrDocumentsHealth, HrDocumentsHealthEndpoint::class, 'https://hr-documents.api.datev.de/platform/v1/actuator/health'],
            'hr-exchange' => [OnlineService::HrExchangeHealth, HrExchangeHealthEndpoint::class, 'https://hr-exchange.api.datev.de/platform/actuator/health'],
            'hr-files' => [OnlineService::HrFilesHealth, HrFilesHealthEndpoint::class, 'https://hr-files.api.datev.de/platform/actuator/health'],
        ];
    }

    /**
     * @param class-string<HealthEndpointAbstract> $endpointClass
     */
    #[DataProvider('services')]
    public function test_health_is_read_from_the_actuator(OnlineService $service, string $endpointClass, string $url): void {
        $client = new MockClient;
        $client->registerMockResponse('GET', 'actuator/health', 200, ['status' => 'DOWN']);

        $health = (new $endpointClass($client))->get();

        $this->assertSame('actuator/health', $client->getRecordedRequests()[0]['uri']);
        $this->assertSame('DOWN', $health?->getStatus());
        $this->assertFalse($health->isUp());
    }

    /**
     * @param class-string<HealthEndpointAbstract> $endpointClass
     */
    #[DataProvider('services')]
    public function test_health_request_uses_the_service_base_path(OnlineService $service, string $endpointClass, string $url): void {
        $handler = new MockHandler([new Response(200, ['Content-Type' => 'application/json'], '{"status":"UP"}')]);
        $client = Client::forApiKey($service, 'app-id', 'app-secret', false, null, false, new HttpClient(['handler' => HandlerStack::create($handler)]));
        $client->setRequestInterval(0.0);

        $health = (new $endpointClass($client))->get();

        $request = $handler->getLastRequest();
        $this->assertNotNull($request);
        $this->assertSame($url, (string) $request->getUri());
        $this->assertSame('app-id', $request->getHeaderLine('X-Datev-Client-ID'));
        $this->assertSame('app-secret', $request->getHeaderLine('X-Datev-Client-Secret'));
        $this->assertTrue($health?->isUp());
    }
}
