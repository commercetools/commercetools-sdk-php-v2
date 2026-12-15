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
 * @implements Builder<ManagedTaxRatesDraft>
 */
final class ManagedTaxRatesDraftBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $key;

    /**

     * @var ?ManagedTaxRateDraftCollection
     */
    private $rates;

    /**
     * <p>User-defined identifier of the ManagedTaxRates.</p>
     * <p>If the value is used by other ManagedTaxRates in the TaxCategory, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * <p>TaxRates of the ManagedTaxRates.</p>
     * <p>If empty, an <a href="ctp:api:type:InvalidInputError">InvalidInput</a> error is returned.</p>
     *

     * @return null|ManagedTaxRateDraftCollection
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
     * @param ?ManagedTaxRateDraftCollection $rates
     * @return $this
     */
    public function withRates(?ManagedTaxRateDraftCollection $rates)
    {
        $this->rates = $rates;

        return $this;
    }


    public function build(): ManagedTaxRatesDraft
    {
        return new ManagedTaxRatesDraftModel(
            $this->key,
            $this->rates
        );
    }

    public static function of(): ManagedTaxRatesDraftBuilder
    {
        return new self();
    }
}
