<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ManagedTaxRates>
 */
final class ManagedTaxRatesBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $key;

    /**

     * @var ?TaxRateCollection
     */
    private $rates;

    /**
     * <p>User-defined identifier of the ManagedTaxRates, unique within the TaxCategory. Referenced by the <code>managedRate</code> field of <a href="ctp:api:type:TaxClassRate">TaxClassRate</a>.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * <p>TaxRates of the ManagedTaxRates, with at most one for each country and state. Each TaxRate has a unique ID across the base and managed TaxRates of the TaxCategory.</p>
     * <p>The <code>includedInPrice</code> value of each TaxRate is inherited from the base TaxRate of the same <code>country</code> and <code>state</code>.</p>
     *

     * @return null|TaxRateCollection
     */
    public function getRates()
    {
        return $this->rates;
    }

    /**
     * @param ?string $key
     * @return $this
     */
    public function withKey(?string $key)
    {
        $this->key = $key;

        return $this;
    }

    /**
     * @param ?TaxRateCollection $rates
     * @return $this
     */
    public function withRates(?TaxRateCollection $rates)
    {
        $this->rates = $rates;

        return $this;
    }


    public function build(): ManagedTaxRates
    {
        return new ManagedTaxRatesModel(
            $this->key,
            $this->rates
        );
    }

    public static function of(): ManagedTaxRatesBuilder
    {
        return new self();
    }
}
