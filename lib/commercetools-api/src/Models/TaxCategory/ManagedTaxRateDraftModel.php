<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class ManagedTaxRateDraftModel extends JsonObjectModel implements ManagedTaxRateDraft
{
    /**
     *
     * @var ?string
     */
    protected $name;

    /**
     *
     * @var ?float
     */
    protected $amount;

    /**
     *
     * @var ?string
     */
    protected $country;

    /**
     *
     * @var ?string
     */
    protected $state;

    /**
     *
     * @var ?SubRateCollection
     */
    protected $subRates;

    /**
     *
     * @var ?string
     */
    protected $taxRoundingTarget;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $name = null,
        ?float $amount = null,
        ?string $country = null,
        ?string $state = null,
        ?SubRateCollection $subRates = null,
        ?string $taxRoundingTarget = null
    ) {
        $this->name = $name;
        $this->amount = $amount;
        $this->country = $country;
        $this->state = $state;
        $this->subRates = $subRates;
        $this->taxRoundingTarget = $taxRoundingTarget;
    }

    /**
     * <p>Name of the TaxRate.</p>
     *
     *
     * @return null|string
     */
    public function getName()
    {
        if (is_null($this->name)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_NAME);
            if (is_null($data)) {
                return null;
            }
            $this->name = (string) $data;
        }

        return $this->name;
    }

    /**
     * <p>Tax rate.</p>
     * <p>Either <code>amount</code> or <code>subRates</code> must be defined. If both are defined, the value of this field must be equal to the sum of the <code>subRates</code> amounts; otherwise, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *
     *
     * @return null|float
     */
    public function getAmount()
    {
        if (is_null($this->amount)) {
            /** @psalm-var ?float $data */
            $data = $this->raw(self::FIELD_AMOUNT);
            if (is_null($data)) {
                return null;
            }
            $this->amount = (float) $data;
        }

        return $this->amount;
    }

    /**
     * <p>Country in which the TaxRate is applied in <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2">ISO 3166-1 alpha-2</a> format.</p>
     * <p>If the TaxCategory has no base TaxRate for the same <code>country</code> and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     * <p>When you create ManagedTaxRates or use <a href="ctp:api:type:TaxCategoryAddManagedTaxRateAction">Add ManagedTaxRate</a>, if the ManagedTaxRates already have a TaxRate for the same <code>country</code> and <code>state</code>, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     * <p>With <a href="ctp:api:type:TaxCategoryChangeManagedTaxRateAction">Change ManagedTaxRate</a>, the <code>country</code> and <code>state</code> identify the existing TaxRate to replace.</p>
     *
     *
     * @return null|string
     */
    public function getCountry()
    {
        if (is_null($this->country)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_COUNTRY);
            if (is_null($data)) {
                return null;
            }
            $this->country = (string) $data;
        }

        return $this->country;
    }

    /**
     * <p>State within the country, such as Texas in the United States.
     * The value is case-sensitive and must use the same casing as the <code>state</code> value in the Cart <code>shippingAddress</code>. Empty strings are treated as if <code>state</code> was omitted.</p>
     *
     *
     * @return null|string
     */
    public function getState()
    {
        if (is_null($this->state)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_STATE);
            if (is_null($data)) {
                return null;
            }
            $this->state = (string) $data;
        }

        return $this->state;
    }

    /**
     * <p>Used when the total tax is a combination of multiple taxes. If <code>amount</code> is defined, the total of all subrates must equal <code>amount</code>.</p>
     *
     *
     * @return null|SubRateCollection
     */
    public function getSubRates()
    {
        if (is_null($this->subRates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_SUB_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->subRates = SubRateCollection::fromArray($data);
        }

        return $this->subRates;
    }

    /**
     * <p>Determines whether the <code>taxRoundingMode</code> of the Cart or Order is applied to the net price or the tax amount when the resulting TaxRate is included in the price. The field is ignored if the base TaxRate has <code>includedInPrice</code> set to <code>false</code>.</p>
     *
     *
     * @return null|string
     */
    public function getTaxRoundingTarget()
    {
        if (is_null($this->taxRoundingTarget)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TAX_ROUNDING_TARGET);
            if (is_null($data)) {
                return null;
            }
            $this->taxRoundingTarget = (string) $data;
        }

        return $this->taxRoundingTarget;
    }


    /**
     * @param ?string $name
     */
    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    /**
     * @param ?float $amount
     */
    public function setAmount(?float $amount): void
    {
        $this->amount = $amount;
    }

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }

    /**
     * @param ?string $state
     */
    public function setState(?string $state): void
    {
        $this->state = $state;
    }

    /**
     * @param ?SubRateCollection $subRates
     */
    public function setSubRates(?SubRateCollection $subRates): void
    {
        $this->subRates = $subRates;
    }

    /**
     * @param ?string $taxRoundingTarget
     */
    public function setTaxRoundingTarget(?string $taxRoundingTarget): void
    {
        $this->taxRoundingTarget = $taxRoundingTarget;
    }
}
