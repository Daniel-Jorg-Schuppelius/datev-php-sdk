<?php
/*
 * Created on   : Fri Jul 03 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : EmployeeExportsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\HrExports;

use APIToolkit\Contracts\Abstracts\{NamedEntity, NamedValues};
use Datev\Contracts\Abstracts\API\Online\EmployeeScopedEndpointAbstract;
use Datev\Entities\Online\HrExports\Absences\{Absences, AbsencesList};
use Datev\Entities\Online\HrExports\AccountingRecords\AccountingRecords;
use Datev\Entities\Online\HrExports\MasterData\{MasterData, MasterDataList};
use Datev\Entities\Online\HrExports\SalaryPayments\{SalaryPayments, SalaryPaymentsList};
use Datev\Entities\Online\HrExports\SalaryTotalValues\{SalaryTotalValues, SalaryTotalValuesList};
use Datev\Entities\Online\HrExports\SocialSecurityPayments\{SocialSecurityPayments, SocialSecurityPaymentsList};
use Datev\Entities\Online\HrExports\TaxPayments\{TaxPayments, TaxPaymentsList};

/**
 * hr:exports v1: Auswertungsdaten eines einzelnen Arbeitnehmers
 * (/clients/{client-id}/employees/{employee-id}/...).
 *
 * Zeitraumfilter über Query-Parameter: payroll_accounting_month(_end),
 * payroll_recalculation_month(_end). Mit *_end liefert die API eine Liste je Monat:
 * dafür die …List()-Methoden; die Einzelmethoden geben dann den ersten Monat zurück.
 */
class EmployeeExportsEndpoint extends EmployeeScopedEndpointAbstract {
    /**
     * @param array<string, mixed> $queryParams
     */
    public function getTaxPayments(array $queryParams = []): ?TaxPayments {
        return $this->fetchEntity(TaxPayments::class, 'taxpayments', $queryParams);
    }

    /**
     * Steuerzahlungen je Monat, auch über einen Zeitraum.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getTaxPaymentsList(array $queryParams = []): ?TaxPaymentsList {
        return $this->fetchList(TaxPaymentsList::class, 'taxpayments', $queryParams);
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function getSocialSecurityPayments(array $queryParams = []): ?SocialSecurityPayments {
        return $this->fetchEntity(SocialSecurityPayments::class, 'socialsecuritypayments', $queryParams);
    }

    /**
     * Sozialversicherungszahlungen je Monat, auch über einen Zeitraum.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getSocialSecurityPaymentsList(array $queryParams = []): ?SocialSecurityPaymentsList {
        return $this->fetchList(SocialSecurityPaymentsList::class, 'socialsecuritypayments', $queryParams);
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function getSalaryTotalValues(array $queryParams = []): ?SalaryTotalValues {
        return $this->fetchEntity(SalaryTotalValues::class, 'salarytotalvalues', $queryParams);
    }

    /**
     * Lohnsummen je Monat, auch über einen Zeitraum.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getSalaryTotalValuesList(array $queryParams = []): ?SalaryTotalValuesList {
        return $this->fetchList(SalaryTotalValuesList::class, 'salarytotalvalues', $queryParams);
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function getSalaryPayments(array $queryParams = []): ?SalaryPayments {
        return $this->fetchEntity(SalaryPayments::class, 'salarypayments', $queryParams);
    }

    /**
     * Lohnzahlungen je Monat, auch über einen Zeitraum.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getSalaryPaymentsList(array $queryParams = []): ?SalaryPaymentsList {
        return $this->fetchList(SalaryPaymentsList::class, 'salarypayments', $queryParams);
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function getMasterData(array $queryParams = []): ?MasterData {
        return $this->fetchEntity(MasterData::class, 'masterdata', $queryParams);
    }

    /**
     * Stammdaten je Monat, auch über einen Zeitraum.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getMasterDataList(array $queryParams = []): ?MasterDataList {
        return $this->fetchList(MasterDataList::class, 'masterdata', $queryParams);
    }

    /**
     * @param array<string, mixed> $queryParams
     */
    public function getAbsences(array $queryParams = []): ?Absences {
        return $this->fetchEntity(Absences::class, 'absences', $queryParams);
    }

    /**
     * Abwesenheiten je Monat, auch über einen Zeitraum.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getAbsencesList(array $queryParams = []): ?AbsencesList {
        return $this->fetchList(AbsencesList::class, 'absences', $queryParams);
    }

    /**
     * Lohnbuchungssätze des Arbeitnehmers (nur LODAS). Die API liefert für einen
     * Monat ein Objekt, für einen Zeitraum eine Liste; beides kommt als Liste zurück.
     *
     * @param array<string, mixed> $queryParams
     */
    public function getAccountingRecords(array $queryParams = []): ?AccountingRecords {
        return $this->fetchList(AccountingRecords::class, 'accountingrecords', $queryParams);
    }

    /**
     * @template T of NamedEntity
     * @param class-string<T> $entityClass
     * @param array<string, mixed> $queryParams
     * @return T|null
     */
    private function fetchEntity(string $entityClass, string $resource, array $queryParams): ?NamedEntity {
        $data = $this->fetchData($resource, $queryParams);
        if ($data === null) {
            return null;
        }

        return new $entityClass(array_is_list($data) ? $data[0] : $data, self::$logger);
    }

    /**
     * @template T of NamedValues
     * @param class-string<T> $listClass
     * @param array<string, mixed> $queryParams
     * @return T|null
     */
    private function fetchList(string $listClass, string $resource, array $queryParams): ?NamedValues {
        $data = $this->fetchData($resource, $queryParams);
        if ($data === null) {
            return null;
        }

        return new $listClass(array_is_list($data) ? $data : [$data], self::$logger);
    }

    /**
     * Ein Monat kommt als Objekt, ein Zeitraum (*_end) als Liste.
     *
     * @param array<string, mixed> $queryParams
     * @return array<int|string, mixed>|null
     */
    private function fetchData(string $resource, array $queryParams): ?array {
        $response = $this->logDebugWithTimer(function () use ($resource, $queryParams) {
            $result = parent::getContents($queryParams, [], "{$this->getEndpointUrl()}/{$resource}");

            return (empty($result) || $result === '[]') ? null : $result;
        }, "Fetching employee {$resource}");

        if ($response === null) {
            return null;
        }

        $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);

        return is_array($data) && $data !== [] ? $data : null;
    }
}
