<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EntityPayloadTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities;

use APIToolkit\Entities\ID;
use Datev\API\Desktop\Endpoints\Accounting\AccountingSequencesEndpoint;
use Datev\API\Desktop\Endpoints\DocumentManagement\DocumentsEndpoint;
use Datev\Entities\Accounting\Records\Record;
use Datev\Entities\Accounting\Sequences\Sequence;
use Datev\Entities\DocumentManagement\Documents\Document;
use Datev\Entities\DocumentManagement\Documents\Updates\DocumentUpdate;
use Datev\Entities\OrderManagement\MonthlyValues\MonthlyValue;
use Datev\Entities\Payroll\Data\Individual\IndividualDatum;
use Datev\Entities\PublicSector\TransactionMeterReadings\TransactionMeterReadingData;
use ERRORToolkit\LoggerRegistry;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Tests\Mocks\MockClient;

/**
 * Was eine Entity nicht übernehmen kann, geht nicht unbemerkt ohne dieses Feld hinaus.
 */
class EntityPayloadTest extends TestCase {
    private const RECORD = ['account_number' => 84000000, 'contra_account_number' => 100010000, 'amount' => 119.0, 'debit_credit_identifier' => 'H', 'date' => '2026-03-15'];

    private string $timeZone;

    protected function setUp(): void {
        $this->timeZone = date_default_timezone_get();
        LoggerRegistry::setLogger(new NullLogger);
    }

    protected function tearDown(): void {
        date_default_timezone_set($this->timeZone);
        LoggerRegistry::resetLogger();
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function unusableRecords(): array {
        return [
            'Kennzeichen' => [['debit_credit_identifier' => 'X'], 'debit_credit_identifier'],
            'Betrag als Text' => [['amount' => 'abc'], 'amount'],
            'Betrag mit drei Nachkommastellen' => [['amount' => 12.345], 'amount'],
            'Betrag 0' => [['amount' => 0], 'amount'],
            'Tippfehler im Feldnamen' => [['ammount' => 10], 'ammount'],
            'Währung' => [['currency_code' => 'EURO'], 'currency_code'],
            'Liste als Buchungstext' => [['posting_description' => ['a']], 'posting_description'],
            'Buchungstext zu lang' => [['posting_description' => str_repeat('ä', 61)], 'posting_description'],
            'Konto mit Nachkommastelle' => [['account_number' => 8400.5], 'account_number'],
            'Konto fehlt' => [['account_number' => null], 'account_number'],
            'relatives Datum' => [['date' => 'next monday'], 'date'],
            'mehrdeutiges Datum' => [['date' => '03/04/2026'], 'date'],
            'Datum gibt es nicht' => [['date' => '2026-02-30'], 'date'],
        ];
    }

    /**
     * datev-entities-03, -04, -16
     *
     * @param array<string, mixed> $change
     */
    #[DataProvider('unusableRecords')]
    public function test_a_sequence_with_an_unusable_record_is_not_sent(array $change, string $field): void {
        $client = new MockClient;
        try {
            self::sequences($client)->create(self::sequence($change + self::RECORD));
            $this->fail('Die Buchung ging ohne das Feld hinaus.');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString("accounting_records[0].{$field}: ", $e->getMessage());
        }

        $this->assertSame([], $client->getRecordedRequests());
    }

    /** datev-entities-03: Schreibweise und Typ sind kein Fehler, solange der Wert eindeutig ist. */
    public function test_unambiguous_input_is_sent_in_the_notation_of_the_spec(): void {
        $client = new MockClient;
        $client->registerMockResponse('POST', '*', 204);

        $this->assertTrue(self::sequences($client)->create(self::sequence([
            'debit_credit_identifier' => 'h',
            'currency_code' => 'eur',
            'amount' => 0.1 + 0.2,
            'account_number' => '0084000000',
            'date' => '15.03.2026',
        ])));

        $record = $client->getRecordedRequests()[0]['options']['json']['accounting_records'][0];
        $this->assertSame(['H', 'EUR', 84000000], [$record['debit_credit_identifier'], $record['currency_code'], $record['account_number']]);
        $this->assertSame('0.3', json_encode($record['amount']));
        $this->assertSame('2026-03-15T00:00:00.000+01:00', $record['date']);
    }

    /** datev-entities-04 */
    public function test_an_empty_date_is_no_date(): void {
        $record = new Record(['date' => '', 'delivery_date' => ' ', 'kost_date' => null] + self::RECORD);

        $this->assertNull($record->getDate());
        $this->assertSame([], $record->getPayloadErrors());
        $this->assertSame([], array_intersect_key($record->toArray(), ['date' => 1, 'delivery_date' => 1, 'kost_date' => 1]));
    }

    /** datev-entities-04: Die Zeitzone der Anwendung verschiebt den Buchungstag nicht. */
    public function test_a_date_without_offset_is_german_local_time(): void {
        date_default_timezone_set('America/New_York');
        $record = new Record(['date' => '2026-03-15', 'delivery_date' => '2026-07-01', 'kost_date' => '2026-03-15T08:00:00-04:00']);

        $this->assertSame('2026-03-15', $record->getDate()?->format('Y-m-d'));
        $this->assertSame([
            'date' => '2026-03-15T00:00:00.000+01:00',
            'delivery_date' => '2026-07-01T00:00:00.000+02:00',
            'kost_date' => '2026-03-15T08:00:00.000-04:00',
        ], $record->toArray());
    }

    /** datev-entities-05 */
    public function test_a_field_of_format_date_carries_no_time(): void {
        $this->assertSame(['date' => '2026-03-15', 'value' => 12.5], (new TransactionMeterReadingData(['date' => '2026-03-15', 'value' => 12.5]))->toArray());
    }

    /** datev-entities-13 */
    public function test_an_empty_entity_sends_nothing(): void {
        foreach ([new Record, new Sequence, new MonthlyValue] as $entity) {
            $this->assertSame([], $entity->toArray(), $entity::class);
        }
    }

    /** datev-entities-16: Das Pattern der DMS-Spec kennt kein Vorzeichen und höchstens zehn Vorkommastellen. */
    public function test_a_document_amount_outside_the_pattern_is_not_sent(): void {
        foreach ([-5.0, 12345678901234.567, 1.005] as $amount) {
            $client = new MockClient;
            try {
                (new DocumentsEndpoint($client))->create(new Document(['amount' => $amount]));
                $this->fail("Betrag {$amount} ging hinaus.");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('amount: ', $e->getMessage());
            }
            $this->assertSame([], $client->getRecordedRequests());
        }

        $this->assertSame('0,30', (new DocumentUpdate(['amount' => 0.1 + 0.2]))->toArray()['amount']);
    }

    /** datev-entities-03: Die Korrektur über setData() räumt den Fehler aus. */
    public function test_a_corrected_value_clears_the_error(): void {
        $record = new Record(['amount' => 'abc', 'ammount' => 10] + self::RECORD);
        $this->assertSame(['ammount', 'amount'], array_keys($record->getPayloadErrors()));

        $record->setData(['amount' => '12,50']);
        $this->assertSame([], $record->getPayloadErrors());
        $this->assertSame(12.5, $record->toArray()['amount']);
    }

    /** datev-entities-03: Ein neues Feld in der Antwort darf das Zurückschreiben der geänderten Entity nicht sperren. */
    public function test_a_response_with_a_new_field_can_be_changed_and_sent(): void {
        $record = new Record(['field_of_a_later_version' => 1] + self::RECORD);
        $this->assertTrue($record->isValid());

        $record->setData(['posting_description' => 'geändert']);
        $this->assertSame([], $record->getPayloadErrors());
    }

    /** datev-entities-11 */
    public function test_an_individual_datum_without_id_can_be_built_and_sent(): void {
        foreach ([['long_field_name' => 'Bonus', 'amount' => '12,5'], (object) ['long_field_name' => 'Bonus', 'amount' => 12.5]] as $input) {
            $payload = (new IndividualDatum($input))->toArray();

            $this->assertArrayNotHasKey('id', $payload);
            $this->assertSame(['long_field_name' => 'Bonus', 'amount' => 12.5], array_filter($payload));
        }
    }

    /**
     * @param array<string, mixed> $record
     */
    private static function sequence(array $record): Sequence {
        return new Sequence(['date_from' => '2026-03-01', 'date_to' => '2026-03-31', 'accounting_records' => [$record]]);
    }

    private static function sequences(MockClient $client): AccountingSequencesEndpoint {
        $endpoint = new AccountingSequencesEndpoint($client);
        $endpoint->setClientId(new ID('c-4711'));
        $endpoint->setFiscalYearId(new ID('20260101'));

        return $endpoint;
    }
}
