<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Message;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<StandalonePriceTaxBasisSetMessagePayload>
 */
final class StandalonePriceTaxBasisSetMessagePayloadBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxBasis;

    /**

     * @var ?string
     */
    private $oldTaxBasis;

    /**
     * <p><code>taxBasis</code> value of the <a href="ctp:api:type:StandalonePrice">StandalonePrice</a> after the <a href="ctp:api:type:StandalonePriceSetTaxBasisAction">Set Tax Basis</a> update action.</p>
     *

     * @return null|string
     */
    public function getTaxBasis()
    {
        return $this->taxBasis;
    }

    /**
     * <p><code>taxBasis</code> value of the <a href="ctp:api:type:StandalonePrice">StandalonePrice</a> before the <a href="ctp:api:type:StandalonePriceSetTaxBasisAction">Set Tax Basis</a> update action.</p>
     *

     * @return null|string
     */
    public function getOldTaxBasis()
    {
        return $this->oldTaxBasis;
    }

    /**
     * @param ?string $taxBasis
     * @return $this
     */
    public function withTaxBasis(?string $taxBasis)
    {
        $this->taxBasis = $taxBasis;

        return $this;
    }

    /**
     * @param ?string $oldTaxBasis
     * @return $this
     */
    public function withOldTaxBasis(?string $oldTaxBasis)
    {
        $this->oldTaxBasis = $oldTaxBasis;

        return $this;
    }


    public function build(): StandalonePriceTaxBasisSetMessagePayload
    {
        return new StandalonePriceTaxBasisSetMessagePayloadModel(
            $this->taxBasis,
            $this->oldTaxBasis
        );
    }

    public static function of(): StandalonePriceTaxBasisSetMessagePayloadBuilder
    {
        return new self();
    }
}
