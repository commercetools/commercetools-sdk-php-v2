<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ManagedTaxRateDraft extends JsonObject
{
    public const FIELD_NAME = 'name';
    public const FIELD_AMOUNT = 'amount';
    public const FIELD_COUNTRY = 'country';
    public const FIELD_STATE = 'state';
    public const FIELD_SUB_RATES = 'subRates';
    public const FIELD_TAX_ROUNDING_TARGET = 'taxRoundingTarget';

    /**
     * <p>Name of the TaxRate.</p>
     *

     * @return null|string
     */
    public function getName();

    /**
     * <p>Tax rate.</p>
     * <p>Either <code>amount</code> or <code>subRates</code> must be defined. If both are defined, the value of this field must be equal to the sum of the <code>subRates</code> amounts; otherwise, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|float
     */
    public function getAmount();

    /**
     * <p>Country in which the TaxRate is applied in <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2">ISO 3166-1 alpha-2</a> format.</p>
     * <p>If the TaxCategory has no base TaxRate for the same <code>country</code> and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     * <p>When you create ManagedTaxRates or use <a href="ctp:api:type:TaxCategoryAddManagedTaxRateAction">Add ManagedTaxRate</a>, if the ManagedTaxRates already have a TaxRate for the same <code>country</code> and <code>state</code>, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     * <p>With <a href="ctp:api:type:TaxCategoryChangeManagedTaxRateAction">Change ManagedTaxRate</a>, the <code>country</code> and <code>state</code> identify the existing TaxRate to replace.</p>
     *

     * @return null|string
     */
    public function getCountry();

    /**
     * <p>State within the country, such as Texas in the United States.
     * The value is case-sensitive and must use the same casing as the <code>state</code> value in the Cart <code>shippingAddress</code>. Empty strings are treated as if <code>state</code> was omitted.</p>
     *

     * @return null|string
     */
    public function getState();

    /**
     * <p>Used when the total tax is a combination of multiple taxes. If <code>amount</code> is defined, the total of all subrates must equal <code>amount</code>.</p>
     *

     * @return null|SubRateCollection
     */
    public function getSubRates();

    /**
     * <p>Determines whether the <code>taxRoundingMode</code> of the Cart or Order is applied to the net price or the tax amount when the resulting TaxRate is included in the price. The field is ignored if the base TaxRate has <code>includedInPrice</code> set to <code>false</code>.</p>
     *

     * @return null|string
     */
    public function getTaxRoundingTarget();

    /**
     * @param ?string $name
     */
    public function setName(?string $name): void;

    /**
     * @param ?float $amount
     */
    public function setAmount(?float $amount): void;

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void;

    /**
     * @param ?string $state
     */
    public function setState(?string $state): void;

    /**
     * @param ?SubRateCollection $subRates
     */
    public function setSubRates(?SubRateCollection $subRates): void;

    /**
     * @param ?string $taxRoundingTarget
     */
    public function setTaxRoundingTarget(?string $taxRoundingTarget): void;
}
