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
 * @implements Builder<TaxCategoryRemoveManagedTaxRateAction>
 */
final class TaxCategoryRemoveManagedTaxRateActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $key;

    /**

     * @var ?string
     */
    private $country;

    /**

     * @var ?string
     */
    private $state;

    /**
     * <p><code>key</code> of the ManagedTaxRates to update.</p>
     * <p>If the ManagedTaxRates have no TaxRate for the <code>key</code>, <code>country</code>, and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * <p>Country of the TaxRate to remove.</p>
     *

     * @return null|string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * <p>State of the TaxRate to remove. Empty strings are treated as if <code>state</code> was omitted.</p>
     *

     * @return null|string
     */
    public function getState()
    {
        return $this->state;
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


    public function build(): TaxCategoryRemoveManagedTaxRateAction
    {
        return new TaxCategoryRemoveManagedTaxRateActionModel(
            $this->key,
            $this->country,
            $this->state
        );
    }

    public static function of(): TaxCategoryRemoveManagedTaxRateActionBuilder
    {
        return new self();
    }
}
