<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxCategoryChangeManagedTaxRateAction extends TaxCategoryUpdateAction
{
    public const FIELD_KEY = 'key';
    public const FIELD_RATE = 'rate';

    /**
     * <p><code>key</code> of the ManagedTaxRates to update.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>New values of the TaxRate. The <code>country</code> and <code>state</code> identify the TaxRate to change.</p>
     * <p>If the ManagedTaxRates have no TaxRate for the <code>key</code>, <code>country</code>, and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|ManagedTaxRateDraft
     */
    public function getRate();

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;

    /**
     * @param ?ManagedTaxRateDraft $rate
     */
    public function setRate(?ManagedTaxRateDraft $rate): void;
}
