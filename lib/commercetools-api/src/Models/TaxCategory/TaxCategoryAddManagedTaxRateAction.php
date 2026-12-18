<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface TaxCategoryAddManagedTaxRateAction extends TaxCategoryUpdateAction
{
    public const FIELD_KEY = 'key';
    public const FIELD_RATE = 'rate';

    /**
     * <p><code>key</code> of the ManagedTaxRates to add the TaxRate to.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>Value to append to the <code>rates</code> array of the ManagedTaxRates.</p>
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
