<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Message;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface StandalonePriceTaxBasisSetMessagePayload extends MessagePayload
{
    public const FIELD_TAX_BASIS = 'taxBasis';
    public const FIELD_OLD_TAX_BASIS = 'oldTaxBasis';

    /**
     * <p><code>taxBasis</code> value of the <a href="ctp:api:type:StandalonePrice">StandalonePrice</a> after the <a href="ctp:api:type:StandalonePriceSetTaxBasisAction">Set Tax Basis</a> update action.</p>
     *

     * @return null|string
     */
    public function getTaxBasis();

    /**
     * <p><code>taxBasis</code> value of the <a href="ctp:api:type:StandalonePrice">StandalonePrice</a> before the <a href="ctp:api:type:StandalonePriceSetTaxBasisAction">Set Tax Basis</a> update action.</p>
     *

     * @return null|string
     */
    public function getOldTaxBasis();

    /**
     * @param ?string $taxBasis
     */
    public function setTaxBasis(?string $taxBasis): void;

    /**
     * @param ?string $oldTaxBasis
     */
    public function setOldTaxBasis(?string $oldTaxBasis): void;
}
