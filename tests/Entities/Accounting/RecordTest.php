<?php
/*
 * Created on   : Sun Jan 26 2025
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : RecordTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities\Accounting;

use Datev\Entities\Accounting\Records\{Record, Records};
use Datev\Enums\DebitCredit;
use Tests\Contracts\EntityTest;

class RecordTest extends EntityTest {
    public function test_create_record(): void {
        $data = [
            "account_number" => 1200,
            "contra_account_number" => 8400,
            "amount" => 119.00,
            "debit_credit_identifier" => "S",
            "date" => "2025-01-15",
        ];
        $record = new Record($data);

        $this->assertInstanceOf(Record::class, $record);
    }

    public function test_create_records(): void {
        $data = [
            "content" => [
                [
                    "account_number" => 1200,
                    "contra_account_number" => 8400,
                    "amount" => 119.00,
                    "debit_credit_identifier" => "S",
                ],
                [
                    "account_number" => 1400,
                    "contra_account_number" => 8401,
                    "amount" => 238.00,
                    "debit_credit_identifier" => "H",
                ],
            ],
        ];
        $records = new Records($data);

        $this->assertInstanceOf(Records::class, $records);
        $this->assertCount(2, $records->getValues());
    }

    public function test_record_sends_debit_credit_identifier_and_posting_description(): void {
        $record = new Record([
            "account_number" => 1200,
            "contra_account_number" => 8400,
            "amount" => 119.00,
            "debit_credit_identifier" => "H",
            "posting_description" => "Erlöse Dezember",
        ]);

        $this->assertSame(DebitCredit::Credit, $record->getDebitCreditIdentifier());
        $this->assertSame("Erlöse Dezember", $record->getPostingDescription());

        $array = $record->toArray();
        $this->assertSame("H", $array["debit_credit_identifier"]);
        $this->assertSame("Erlöse Dezember", $array["posting_description"]);
        $this->assertArrayNotHasKey("debit_credit", $array);
    }

    public function test_legacy_debit_credit_key_is_still_accepted(): void {
        $record = new Record(["amount" => 10.0, "debit_credit" => "H"]);

        $this->assertSame(DebitCredit::Credit, $record->getDebitCreditIdentifier());
        $this->assertSame("H", $record->toArray()["debit_credit_identifier"]);
        $this->assertArrayNotHasKey("debit_credit", $record->toArray());
    }
}
