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
 * @implements Builder<TaxCategoryAddManagedTaxRateAction>
 */
final class TaxCategoryAddManagedTaxRateActionBuilder implements Builder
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
     * <p><code>key</code> of the ManagedTaxRates to add the TaxRate to.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * <p>Value to append to the <code>rates</code> array of the ManagedTaxRates.</p>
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

    public function build(): TaxCategoryAddManagedTaxRateAction
    {
        return new TaxCategoryAddManagedTaxRateActionModel(
            $this->key,
            $this->rate instanceof ManagedTaxRateDraftBuilder ? $this->rate->build() : $this->rate
        );
    }

    public static function of(): TaxCategoryAddManagedTaxRateActionBuilder
    {
        return new self();
    }
}
