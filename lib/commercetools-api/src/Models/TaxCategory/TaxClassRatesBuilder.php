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
 * @implements Builder<TaxClassRates>
 */
final class TaxClassRatesBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxClass;

    /**

     * @var ?TaxClassRateCollection
     */
    private $rates;

    /**
     * <p>Key of the tax class. Set it as <code>taxClass</code> on a <a href="ctp:api:type:Product">Product</a> or a Product Variant to apply the tax class. Unique within the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
    }

    /**
     * <p>Countries and states where the tax class uses a TaxRate of <a href="ctp:api:type:ManagedTaxRates">ManagedTaxRates</a> instead of the base TaxRate.
     * If empty, the tax class is declared without deviations and always uses the base TaxRates.</p>
     *

     * @return null|TaxClassRateCollection
     */
    public function getRates()
    {
        return $this->rates;
    }

    /**
     * @param ?string $taxClass
     * @return $this
     */
    public function withTaxClass(?string $taxClass)
    {
        $this->taxClass = $taxClass;

        return $this;
    }

    /**
     * @param ?TaxClassRateCollection $rates
     * @return $this
     */
    public function withRates(?TaxClassRateCollection $rates)
    {
        $this->rates = $rates;

        return $this;
    }


    public function build(): TaxClassRates
    {
        return new TaxClassRatesModel(
            $this->taxClass,
            $this->rates
        );
    }

    public static function of(): TaxClassRatesBuilder
    {
        return new self();
    }
}
