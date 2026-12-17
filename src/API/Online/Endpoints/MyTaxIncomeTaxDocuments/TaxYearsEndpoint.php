<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : TaxYearsEndpoint.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\API\Online\Endpoints\MyTaxIncomeTaxDocuments;

use Datev\Contracts\Abstracts\API\Online\ClientScopedEndpointAbstract;
use Datev\Entities\Online\MyTaxIncomeTaxDocuments\TaxYears\TaxYears;

/**
 * my-tax:income-tax-documents v1: Steuerjahre eines Mandanten.
 */
class TaxYearsEndpoint extends ClientScopedEndpointAbstract {
    protected string $endpointSuffix = 'tax-years';

    public function getTaxYears(): ?TaxYears {
        return $this->logDebugWithTimer(function () {
            $response = parent::getContents();

            if (empty($response) || $response === '[]') {
                return null;
            }

            return TaxYears::fromJson($response, self::$logger);
        }, 'Fetching MyTax tax years');
    }

    /**
     * Legt ein Steuerjahr an (201 ohne Inhalt); anlegbar sind die addable_tax_years.
     */
    public function create(int $taxYear): void {
        $this->logDebugWithTimer(function () use ($taxYear): void {
            parent::postContents(['tax_year' => $taxYear], ['retry_non_idempotent' => false], $this->getEndpointUrl(), 201);
        }, "Creating MyTax tax year {$taxYear}");
    }
}
