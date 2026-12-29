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
 * @implements Builder<TaxCategoryAddTaxClassAction>
 */
final class TaxCategoryAddTaxClassActionBuilder implements Builder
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
     * <p>Key of the tax class to add.</p>
     * <p>If the value is used by another tax class in the TaxCategory, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
    }

    /**
     * <p>Countries and states where the tax class uses a TaxRate of <a href="ctp:api:type:ManagedTaxRates">ManagedTaxRates</a> instead of the base TaxRate.
     * If omitted, the tax class is declared without deviations.</p>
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


    public function build(): TaxCategoryAddTaxClassAction
    {
        return new TaxCategoryAddTaxClassActionModel(
            $this->taxClass,
            $this->rates
        );
    }

    public static function of(): TaxCategoryAddTaxClassActionBuilder
    {
        return new self();
    }
}
