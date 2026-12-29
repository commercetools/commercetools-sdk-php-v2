<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ManagedTaxRateDraft>
 */
final class ManagedTaxRateDraftBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $name;

    /**

     * @var ?float
     */
    private $amount;

    /**

     * @var ?string
     */
    private $country;

    /**

     * @var ?string
     */
    private $state;

    /**

     * @var ?SubRateCollection
     */
    private $subRates;

    /**

     * @var ?string
     */
    private $taxRoundingTarget;

    /**
     * <p>Name of the TaxRate.</p>
     *

     * @return null|string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * <p>Tax rate.</p>
     * <p>Either <code>amount</code> or <code>subRates</code> must be defined. If both are defined, the value of this field must be equal to the sum of the <code>subRates</code> amounts; otherwise, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|float
     */
    public function getAmount()
    {
        return $this->amount;
    }

    /**
     * <p>Country in which the TaxRate is applied in <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2">ISO 3166-1 alpha-2</a> format.</p>
     * <p>If the TaxCategory has no base TaxRate for the same <code>country</code> and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     * <p>When you create ManagedTaxRates or use <a href="ctp:api:type:TaxCategoryAddManagedTaxRateAction">Add ManagedTaxRate</a>, if the ManagedTaxRates already have a TaxRate for the same <code>country</code> and <code>state</code>, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     * <p>With <a href="ctp:api:type:TaxCategoryChangeManagedTaxRateAction">Change ManagedTaxRate</a>, the <code>country</code> and <code>state</code> identify the existing TaxRate to replace.</p>
     *

     * @return null|string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * <p>State within the country, such as Texas in the United States.
     * The value is case-sensitive and must use the same casing as the <code>state</code> value in the Cart <code>shippingAddress</code>. Empty strings are treated as if <code>state</code> was omitted.</p>
     *

     * @return null|string
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * <p>Used when the total tax is a combination of multiple taxes. If <code>amount</code> is defined, the total of all subrates must equal <code>amount</code>.</p>
     *

     * @return null|SubRateCollection
     */
    public function getSubRates()
    {
        return $this->subRates;
    }

    /**
     * <p>Determines whether the <code>taxRoundingMode</code> of the Cart or Order is applied to the net price or the tax amount when the resulting TaxRate is included in the price. The field is ignored if the base TaxRate has <code>includedInPrice</code> set to <code>false</code>.</p>
     *

     * @return null|string
     */
    public function getTaxRoundingTarget()
    {
        return $this->taxRoundingTarget;
    }

    /**
     * @param ?string $name
     * @return $this
     */
    public function withName(?string $name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @param ?float $amount
     * @return $this
     */
    public function withAmount(?float $amount)
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @param ?string $country
     * @return $this
     */
    public function withCountry(?string $country)
    {
        $this->country = $country;

        return $this;
    }

    /**
     * @param ?string $state
     * @return $this
     */
    public function withState(?string $state)
    {
        $this->state = $state;

        return $this;
    }

    /**
     * @param ?SubRateCollection $subRates
     * @return $this
     */
    public function withSubRates(?SubRateCollection $subRates)
    {
        $this->subRates = $subRates;

        return $this;
    }

    /**
     * @param ?string $taxRoundingTarget
     * @return $this
     */
    public function withTaxRoundingTarget(?string $taxRoundingTarget)
    {
        $this->taxRoundingTarget = $taxRoundingTarget;

        return $this;
    }


    public function build(): ManagedTaxRateDraft
    {
        return new ManagedTaxRateDraftModel(
            $this->name,
            $this->amount,
            $this->country,
            $this->state,
            $this->subRates,
            $this->taxRoundingTarget
        );
    }

    public static function of(): ManagedTaxRateDraftBuilder
    {
        return new self();
    }
}
