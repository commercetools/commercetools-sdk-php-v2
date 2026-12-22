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
final class TaxClassRatesDraftModel extends JsonObjectModel implements TaxClassRatesDraft
{
    /**
     *
     * @var ?string
     */
    protected $taxClass;

    /**
     *
     * @var ?TaxClassRateCollection
     */
    protected $rates;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $taxClass = null,
        ?TaxClassRateCollection $rates = null
    ) {
        $this->taxClass = $taxClass;
        $this->rates = $rates;
    }

    /**
     * <p>Key of the tax class.</p>
     * <p>If the value is used by another tax class in the TaxCategory, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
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
     * <p>Countries and states where the tax class uses a TaxRate of <a href="ctp:api:type:ManagedTaxRates">ManagedTaxRates</a> instead of the base TaxRate.
     * If omitted, the tax class is declared without deviations.</p>
     *
     *
     * @return null|TaxClassRateCollection
     */
    public function getRates()
    {
        if (is_null($this->rates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->rates = TaxClassRateCollection::fromArray($data);
        }

        return $this->rates;
    }


    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void
    {
        $this->taxClass = $taxClass;
    }

    /**
     * @param ?TaxClassRateCollection $rates
     */
    public function setRates(?TaxClassRateCollection $rates): void
    {
        $this->rates = $rates;
    }
}
