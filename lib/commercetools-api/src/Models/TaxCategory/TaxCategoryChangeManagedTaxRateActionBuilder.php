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
 * @implements Builder<TaxCategoryChangeManagedTaxRateAction>
 */
final class TaxCategoryChangeManagedTaxRateActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $key;

    /**

     * @var null|ManagedTaxRateDraft|ManagedTaxRateDraftBuilder
     */
    private $rate;

    /**
     * <p><code>key</code> of the ManagedTaxRates to update.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * <p>New values of the TaxRate. The <code>country</code> and <code>state</code> identify the TaxRate to change.</p>
     * <p>If the ManagedTaxRates have no TaxRate for the <code>key</code>, <code>country</code>, and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|ManagedTaxRateDraft
     */
    public function getRate()
    {
        return $this->rate instanceof ManagedTaxRateDraftBuilder ? $this->rate->build() : $this->rate;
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
     * @param ?ManagedTaxRateDraft $rate
     * @return $this
     */
    public function withRate(?ManagedTaxRateDraft $rate)
    {
        $this->rate = $rate;

        return $this;
    }

    /**
     * @deprecated use withRate() instead
     * @return $this
     */
    public function withRateBuilder(?ManagedTaxRateDraftBuilder $rate)
    {
        $this->rate = $rate;

        return $this;
    }

    public function build(): TaxCategoryChangeManagedTaxRateAction
    {
        return new TaxCategoryChangeManagedTaxRateActionModel(
            $this->key,
            $this->rate instanceof ManagedTaxRateDraftBuilder ? $this->rate->build() : $this->rate
        );
    }

    public static function of(): TaxCategoryChangeManagedTaxRateActionBuilder
    {
        return new self();
    }
}
