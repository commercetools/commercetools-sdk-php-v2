<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ManagedTaxRatesDraft extends JsonObject
{
    public const FIELD_KEY = 'key';
    public const FIELD_RATES = 'rates';

    /**
     * <p>User-defined identifier of the ManagedTaxRates.</p>
     * <p>If the value is used by other ManagedTaxRates in the TaxCategory, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>TaxRates of the ManagedTaxRates.</p>
     * <p>If empty, an <a href="ctp:api:type:InvalidInputError">InvalidInput</a> error is returned.</p>
     *

     * @return null|ManagedTaxRateDraftCollection
     */
    public function getRates();

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;

    /**
     * @param ?ManagedTaxRateDraftCollection $rates
     */
    public function setRates(?ManagedTaxRateDraftCollection $rates): void;
}
