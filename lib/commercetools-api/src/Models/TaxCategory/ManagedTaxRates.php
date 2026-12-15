<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ManagedTaxRates extends JsonObject
{
    public const FIELD_KEY = 'key';
    public const FIELD_RATES = 'rates';

    /**
     * <p>User-defined identifier of the ManagedTaxRates, unique within the TaxCategory. Referenced by the <code>managedRate</code> field of <a href="ctp:api:type:TaxClassRate">TaxClassRate</a>.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>TaxRates of the ManagedTaxRates, with at most one for each country and state. Each TaxRate has a unique ID across the base and managed TaxRates of the TaxCategory.</p>
     * <p>The <code>includedInPrice</code> value of each TaxRate is inherited from the base TaxRate of the same <code>country</code> and <code>state</code>.</p>
     *

     * @return null|TaxRateCollection
     */
    public function getRates();

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;

    /**
     * @param ?TaxRateCollection $rates
     */
    public function setRates(?TaxRateCollection $rates): void;
}
