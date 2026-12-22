<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxClassRates extends JsonObject
{
    public const FIELD_TAX_CLASS = 'taxClass';
    public const FIELD_RATES = 'rates';

    /**
     * <p>Key of the tax class. Set it as <code>taxClass</code> on a <a href="ctp:api:type:Product">Product</a> or a Product Variant to apply the tax class. Unique within the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * <p>Countries and states where the tax class uses a TaxRate of <a href="ctp:api:type:ManagedTaxRates">ManagedTaxRates</a> instead of the base TaxRate.
     * If empty, the tax class is declared without deviations and always uses the base TaxRates.</p>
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
