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
final class ManagedTaxRatesModel extends JsonObjectModel implements ManagedTaxRates
{
    /**
     *
     * @var ?string
     */
    protected $key;

    /**
     *
     * @var ?TaxRateCollection
     */
    protected $rates;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $key = null,
        ?TaxRateCollection $rates = null
    ) {
        $this->key = $key;
        $this->rates = $rates;
    }

    /**
     * <p>User-defined identifier of the ManagedTaxRates, unique within the TaxCategory. Referenced by the <code>managedRate</code> field of <a href="ctp:api:type:TaxClassRate">TaxClassRate</a>.</p>
     *
     *
     * @return null|string
     */
    public function getKey()
    {
        if (is_null($this->key)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_KEY);
            if (is_null($data)) {
                return null;
            }
            $this->key = (string) $data;
        }

        return $this->key;
    }

    /**
     * <p>TaxRates of the ManagedTaxRates, with at most one for each country and state. Each TaxRate has a unique ID across the base and managed TaxRates of the TaxCategory.</p>
     * <p>The <code>includedInPrice</code> value of each TaxRate is inherited from the base TaxRate of the same <code>country</code> and <code>state</code>.</p>
     *
     *
     * @return null|TaxRateCollection
     */
    public function getRates()
    {
        if (is_null($this->rates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->rates = TaxRateCollection::fromArray($data);
        }

        return $this->rates;
    }


    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void
    {
        $this->key = $key;
    }

    /**
     * @param ?TaxRateCollection $rates
     */
    public function setRates(?TaxRateCollection $rates): void
    {
        $this->rates = $rates;
    }
}
