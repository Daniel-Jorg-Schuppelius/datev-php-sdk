<?php
/*
 * Created on   : Sun Oct 06 2024
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : IndividualDatumTest.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Tests\Entities\Payroll;

use Datev\Entities\Payroll\Data\Individual\{IndividualData, IndividualDatum};
use Tests\Contracts\EntityTest;

class IndividualDatumTest extends EntityTest {
    public function test_create_individual_datum(): void {
        $data = [
            'id' => '00001',
            'long_field_name' => 'Firmenwagen',
            'short_field_name' => 'KFZ',
            'date' => '2019-01-01',
            'amount' => '149.98',
            'long_field_name2' => 'Firmenwagen',
            'short_field_name2' => 'KFZ',
            'date2' => '2019-01-01',
            'amount2' => '149.98',
            'long_field_name3' => 'Firmenwagen',
            'short_field_name3' => 'KFZ',
            'date3' => '2019-01-01',
            'amount3' => '149.98',
            'long_field_name4' => 'Firmenwagen',
            'short_field_name4' => 'KFZ',
            'date4' => '2019-01-01',
            'amount4' => '149.98',
            'long_field_name5' => 'Firmenwagen',
            'short_field_name5' => 'KFZ',
            'date5' => '2019-01-01',
            'amount5' => '149.98',
            'long_field_name6' => 'Firmenwagen',
            'short_field_name6' => 'KFZ',
            'date6' => '2019-01-01',
            'amount6' => '149.98',
            'long_field_name7' => 'Firmenwagen',
            'short_field_name7' => 'KFZ',
            'date7' => '2019-01-01',
            'amount7' => '149.98',
            'long_field_name8' => 'Firmenwagen',
            'short_field_name8' => 'KFZ',
            'date8' => '2019-01-01',
            'amount8' => '149.98',
        ];

        $individualDatum = new IndividualDatum($data);
        $this->assertTrue($individualDatum->isValid());
        $this->assertInstanceOf(IndividualDatum::class, new IndividualDatum);
        $this->assertInstanceOf(IndividualDatum::class, $individualDatum);
        $this->assertEquals($data, $individualDatum->toArray());
        $this->assertEquals('00001', $individualDatum->getID()?->getValue());
    }

    public function test_flat_getters_read_the_field_sets_and_keep_gaps(): void {
        $individualDatum = new IndividualDatum([
            'id' => '00001',
            'long_field_name' => 'Firmenwagen',
            'amount' => 149.98,
            'long_field_name3' => 'Jobticket',
            'date3' => '2024-03-01',
        ]);

        $this->assertSame('Firmenwagen', $individualDatum->getLongFieldName());
        $this->assertSame(149.98, $individualDatum->getAmount());
        $this->assertNull($individualDatum->getLongFieldName2());
        $this->assertSame('Jobticket', $individualDatum->getLongFieldName3());
        $this->assertSame('2024-03-01', $individualDatum->getDate3()?->format('Y-m-d'));
        $this->assertSame([0, 2], array_keys($individualDatum->getRecords()));
        $this->assertSame('Jobticket', $individualDatum->toArray()['long_field_name3']);
        $this->assertArrayNotHasKey('long_field_name2', $individualDatum->toArray());
    }

    public function test_create_individual_data(): void {
        $json = '[{"id":"00001","long_field_name":"Firmenwagen","short_field_name":"KFZ","date":"2019-01-01","amount":149.98,"long_field_name2":"Firmenwagen","short_field_name2":"KFZ","date2":"2019-01-01","amount2":149.98,"long_field_name3":"Firmenwagen","short_field_name3":"KFZ","date3":"2019-01-01","amount3":149.98,"long_field_name4":"Firmenwagen","short_field_name4":"KFZ","date4":"2019-01-01","amount4":149.98,"long_field_name5":"Firmenwagen","short_field_name5":"KFZ","date5":"2019-01-01","amount5":149.98,"long_field_name6":"Firmenwagen","short_field_name6":"KFZ","date6":"2019-01-01","amount6":149.98,"long_field_name7":"Firmenwagen","short_field_name7":"KFZ","date7":"2019-01-01","amount7":149.98,"long_field_name8":"Firmenwagen","short_field_name8":"KFZ","date8":"2019-01-01","amount8":149.98}]';

        $individualData = IndividualData::fromJson($json);

        $this->assertEquals($json, $individualData->toJSON());
    }
}
