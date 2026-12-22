<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\StandalonePrice;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<StandalonePriceSetTaxBasisAction>
 */
final class StandalonePriceSetTaxBasisActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxBasis;

    /**
     * <p>Value to set. If omitted, any existing value is removed, and <code>includedInPrice</code> of the <a href="ctp:api:type:TaxRate">TaxRate</a> determines whether the Price includes tax.</p>
     *

     * @return null|string
     */
    public function getTaxBasis()
    {
        return $this->taxBasis;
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


    public function build(): StandalonePriceSetTaxBasisAction
    {
        return new StandalonePriceSetTaxBasisActionModel(
            $this->taxBasis
        );
    }

    public static function of(): StandalonePriceSetTaxBasisActionBuilder
    {
        return new self();
    }
}
