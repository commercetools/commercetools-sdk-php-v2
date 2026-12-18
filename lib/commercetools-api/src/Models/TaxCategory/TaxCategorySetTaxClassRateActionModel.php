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
final class TaxCategorySetTaxClassRateActionModel extends JsonObjectModel implements TaxCategorySetTaxClassRateAction
{
    public const DISCRIMINATOR_VALUE = 'setTaxClassRate';
    /**
     *
     * @var ?string
     */
    protected $action;

    /**
     *
     * @var ?string
     */
    protected $taxClass;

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
     * @var ?string
     */
    protected $managedRate;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $taxClass = null,
        ?string $country = null,
        ?string $state = null,
        ?string $managedRate = null,
        ?string $action = null
    ) {
        $this->taxClass = $taxClass;
        $this->country = $country;
        $this->state = $state;
        $this->managedRate = $managedRate;
        $this->action = $action ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getAction()
    {
        if (is_null($this->action)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_ACTION);
            if (is_null($data)) {
                return null;
            }
            $this->action = (string) $data;
        }

        return $this->action;
    }

    /**
     * <p>Key of the tax class to update.</p>
     * <p>If the TaxCategory has no tax class with this key, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *
     *
     * @return null|string
     */
    public function getTaxClass()
    {
        if (is_null($this->taxClass)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TAX_CLASS);
            if (is_null($data)) {
                return null;
            }
            $this->taxClass = (string) $data;
        }

        return $this->taxClass;
    }

    /**
     * <p>Country in which the TaxClassRate applies.</p>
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
     * <p>State within the country. Empty strings are treated as if <code>state</code> was omitted.</p>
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
     * <p><code>key</code> of the <a href="ctp:api:type:ManagedTaxRates">ManagedTaxRates</a> whose TaxRate for the same <code>country</code> and <code>state</code> applies to the tax class.</p>
     * <p>If the ManagedTaxRates with this <code>key</code> have no TaxRate for the <code>country</code> and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *
     *
     * @return null|string
     */
    public function getManagedRate()
    {
        if (is_null($this->managedRate)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_MANAGED_RATE);
            if (is_null($data)) {
                return null;
            }
            $this->managedRate = (string) $data;
        }

        return $this->managedRate;
    }


    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void
    {
        $this->taxClass = $taxClass;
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
     * @param ?string $managedRate
     */
    public function setManagedRate(?string $managedRate): void
    {
        $this->managedRate = $managedRate;
    }
}
