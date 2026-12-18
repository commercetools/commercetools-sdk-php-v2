<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Product;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ProductSetTaxClassAction extends ProductUpdateAction
{
    public const FIELD_TAX_CLASS = 'taxClass';

    /**
     * <p>Key of the tax class to set. If omitted, any existing value is removed.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void;
}
