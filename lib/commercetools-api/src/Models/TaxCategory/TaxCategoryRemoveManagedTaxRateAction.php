<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxCategoryRemoveManagedTaxRateAction extends TaxCategoryUpdateAction
{
    public const FIELD_KEY = 'key';
    public const FIELD_COUNTRY = 'country';
    public const FIELD_STATE = 'state';

    /**
     * <p><code>key</code> of the ManagedTaxRates to update.</p>
     * <p>If the ManagedTaxRates have no TaxRate for the <code>key</code>, <code>country</code>, and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>Country of the TaxRate to remove.</p>
     *

     * @return null|string
     */
    public function getCountry();

    /**
     * <p>State of the TaxRate to remove. Empty strings are treated as if <code>state</code> was omitted.</p>
     *

     * @return null|string
     */
    public function getState();

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void;

    /**
     * @param ?string $state
     */
    public function setState(?string $state): void;
}
