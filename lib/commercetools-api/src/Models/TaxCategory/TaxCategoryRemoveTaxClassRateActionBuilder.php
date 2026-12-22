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
 * @implements Builder<TaxCategoryRemoveTaxClassRateAction>
 */
final class TaxCategoryRemoveTaxClassRateActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxClass;

    /**

     * @var ?string
     */
    private $country;

    /**

     * @var ?string
     */
    private $state;

    /**
     * <p>Key of the tax class to update.</p>
     * <p>If the TaxCategory has no tax class with this key, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
    }

    /**
     * <p>Country of the TaxClassRate to remove.</p>
     * <p>If the tax class has no TaxClassRate for the <code>country</code> and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * <p>State of the TaxClassRate to remove. Empty strings are treated as if <code>state</code> was omitted.</p>
     *

     * @return null|string
     */
    public function getState()
    {
        return $this->state;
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
     * @param ?string $country
     * @return $this
     */
    public function withCountry(?string $country)
    {
        $this->country = $country;

        return $this;
    }

    /**
     * @param ?string $state
     * @return $this
     */
    public function withState(?string $state)
    {
        $this->state = $state;

        return $this;
    }


    public function build(): TaxCategoryRemoveTaxClassRateAction
    {
        return new TaxCategoryRemoveTaxClassRateActionModel(
            $this->taxClass,
            $this->country,
            $this->state
        );
    }

    public static function of(): TaxCategoryRemoveTaxClassRateActionBuilder
    {
        return new self();
    }
}
