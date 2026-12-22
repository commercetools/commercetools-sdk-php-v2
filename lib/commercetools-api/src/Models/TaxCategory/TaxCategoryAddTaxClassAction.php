<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxCategoryAddTaxClassAction extends TaxCategoryUpdateAction
{
    public const FIELD_TAX_CLASS = 'taxClass';
    public const FIELD_RATES = 'rates';

    /**
     * <p>Key of the tax class to add.</p>
     * <p>If the value is used by another tax class in the TaxCategory, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * <p>Countries and states where the tax class uses a TaxRate of <a href="ctp:api:type:ManagedTaxRates">ManagedTaxRates</a> instead of the base TaxRate.
     * If omitted, the tax class is declared without deviations.</p>
     *

     * @return null|TaxClassRateCollection
     */
    public function getRates();

    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void;

    /**
     * @param ?TaxClassRateCollection $rates
     */
    public function setRates(?TaxClassRateCollection $rates): void;
}
