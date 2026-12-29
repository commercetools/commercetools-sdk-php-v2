<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxCategoryRemoveTaxClassRateAction extends TaxCategoryUpdateAction
{
    public const FIELD_TAX_CLASS = 'taxClass';
    public const FIELD_COUNTRY = 'country';
    public const FIELD_STATE = 'state';

    /**
     * <p>Key of the tax class to update.</p>
     * <p>If the TaxCategory has no tax class with this key, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * <p>Country of the TaxClassRate to remove.</p>
     * <p>If the tax class has no TaxClassRate for the <code>country</code> and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getCountry();

    /**
     * <p>State of the TaxClassRate to remove. Empty strings are treated as if <code>state</code> was omitted.</p>
     *

     * @return null|string
     */
    public function getState();

    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void;

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void;

    /**
     * @param ?string $state
     */
    public function setState(?string $state): void;
}
