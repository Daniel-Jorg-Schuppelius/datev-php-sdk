<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : ClientLoggingTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\API;

use Datev\API\Desktop\Client as DesktopClient;
use Datev\API\Online\{Client as OnlineClient, OnlineService};
use GuzzleHttp\{Client as HttpClient, HandlerStack};
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\{Response, Utils};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\RecordingLogger;

/**
 * Das Debug-Log der Clients nennt weder Zugangsdaten noch Nutzdaten.
 */
final class ClientLoggingTest extends TestCase {
    private RecordingLogger $logger;

    protected function setUp(): void {
        parent::setUp();
        $this->logger = new RecordingLogger;
    }

    #[DataProvider('services')]
    public function test_the_client_secret_stays_out_of_the_log(OnlineService $service): void {
        $client = OnlineClient::forApiKey($service, 'client-id-1', 'geheimes-secret', true, $this->logger, false, $this->httpClient());
        $client->setRequestInterval(0.0);
        $client->get('health', ['headers' => ['Notify-Auth' => 'Bearer callback-token']]);

        $this->assertStringContainsString('client-id-1', $this->logger->text());
        $this->assertStringNotContainsString('geheimes-secret', $this->logger->text());
        $this->assertStringNotContainsString('callback-token', $this->logger->text());
    }

    /**
     * @return array<string, array{0: OnlineService}>
     */
    public static function services(): array {
        $services = [];
        foreach (OnlineService::cases() as $service) {
            $services[$service->name] = [$service];
        }

        return $services;
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('payloads')]
    public function test_payloads_stay_out_of_the_log(string $method, array $options, string $expected): void {
        $online = new OnlineClient(OnlineService::HrFiles, logger: $this->logger, httpClient: $this->httpClient());
        $desktop = new DesktopClient(logger: $this->logger, httpClient: $this->httpClient());

        foreach ([$online, $desktop] as $client) {
            $client->setRequestInterval(0.0);
            $client->{$method}('clients', $options);
        }

        $this->assertSame(2, substr_count($this->logger->text(), $expected));
        $this->assertStringNotContainsString('Mustermann', $this->logger->text());
    }

    /**
     * @return array<string, array{0: string, 1: array<string, mixed>, 2: string}>
     */
    public static function payloads(): array {
        $contents = 'Lohnabrechnung Mustermann';

        return [
            'Datei als Text' => ['post', ['multipart' => [['name' => 'file', 'contents' => $contents, 'filename' => 'a.pdf']]], '[25 bytes]'],
            'Datei als Stream' => ['post', ['multipart' => [['name' => 'file', 'contents' => Utils::streamFor($contents)]]], '[stream, 25 bytes]'],
            'Objekt' => ['put', ['json' => ['surname' => 'Mustermann', 'iban' => 'DE1']], '[fields: surname, iban]'],
            'Liste' => ['post', ['json' => [['surname' => 'Mustermann']]], '[list of 1, fields: surname]'],
            'Stream als Body' => ['post', ['body' => Utils::streamFor($contents)], '[stream, 25 bytes]'],
        ];
    }

    private function httpClient(): HttpClient {
        return new HttpClient(['handler' => HandlerStack::create(new MockHandler([new Response(200, [], '{}'), new Response(200, [], '{}')]))]);
    }
}
