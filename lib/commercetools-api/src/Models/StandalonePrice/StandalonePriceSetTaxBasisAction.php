<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\StandalonePrice;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface StandalonePriceSetTaxBasisAction extends StandalonePriceUpdateAction
{
    public const FIELD_TAX_BASIS = 'taxBasis';

    /**
     * <p>Value to set. If omitted, any existing value is removed, and <code>includedInPrice</code> of the <a href="ctp:api:type:TaxRate">TaxRate</a> determines whether the Price includes tax.</p>
     *

     * @return null|string
     */
    public function getTaxBasis();

    /**
     * @param ?string $taxBasis
     */
    public function setTaxBasis(?string $taxBasis): void;
}
