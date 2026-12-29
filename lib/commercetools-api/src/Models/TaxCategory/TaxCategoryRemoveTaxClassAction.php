<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxCategoryRemoveTaxClassAction extends TaxCategoryUpdateAction
{
    public const FIELD_TAX_CLASS = 'taxClass';

    /**
     * <p>Key of the tax class to remove.</p>
     * <p>If the TaxCategory has no tax class with this key, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void;
}
