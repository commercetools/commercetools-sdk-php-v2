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
final class ManagedTaxRatesDraftModel extends JsonObjectModel implements ManagedTaxRatesDraft
{
    /**
     *
     * @var ?string
     */
    protected $key;

    /**
     *
     * @var ?ManagedTaxRateDraftCollection
     */
    protected $rates;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $key = null,
        ?ManagedTaxRateDraftCollection $rates = null
    ) {
        $this->key = $key;
        $this->rates = $rates;
    }

    /**
     * <p>User-defined identifier of the ManagedTaxRates.</p>
     * <p>If the value is used by other ManagedTaxRates in the TaxCategory, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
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
     * <p>TaxRates of the ManagedTaxRates.</p>
     * <p>If empty, an <a href="ctp:api:type:InvalidInputError">InvalidInput</a> error is returned.</p>
     *
     *
     * @return null|ManagedTaxRateDraftCollection
     */
    public function getRates()
    {
        if (is_null($this->rates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->rates = ManagedTaxRateDraftCollection::fromArray($data);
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
     * @param ?ManagedTaxRateDraftCollection $rates
     */
    public function setRates(?ManagedTaxRateDraftCollection $rates): void
    {
        $this->rates = $rates;
    }
}
