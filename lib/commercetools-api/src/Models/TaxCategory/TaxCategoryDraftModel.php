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
final class TaxCategoryDraftModel extends JsonObjectModel implements TaxCategoryDraft
{
    /**
     *
     * @var ?string
     */
    protected $name;

    /**
     *
     * @var ?string
     */
    protected $description;

    /**
     *
     * @var ?TaxRateDraftCollection
     */
    protected $rates;

    /**
     *
     * @var ?ManagedTaxRatesDraftCollection
     */
    protected $managedRates;

    /**
     *
     * @var ?TaxClassRatesDraftCollection
     */
    protected $classRates;

    /**
     *
     * @var ?string
     */
    protected $key;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $name = null,
        ?string $description = null,
        ?TaxRateDraftCollection $rates = null,
        ?ManagedTaxRatesDraftCollection $managedRates = null,
        ?TaxClassRatesDraftCollection $classRates = null,
        ?string $key = null
    ) {
        $this->name = $name;
        $this->description = $description;
        $this->rates = $rates;
        $this->managedRates = $managedRates;
        $this->classRates = $classRates;
        $this->key = $key;
    }

    /**
     * <p>Name of the TaxCategory.</p>
     * <p>If the provided name is used by another TaxCategory in the Project, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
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
     * <p>Description of the TaxCategory.</p>
     *
     *
     * @return null|string
     */
    public function getDescription()
    {
        if (is_null($this->description)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_DESCRIPTION);
            if (is_null($data)) {
                return null;
            }
            $this->description = (string) $data;
        }

        return $this->description;
    }

    /**
     * <p>Tax rates and subrates of states and countries.</p>
     *
     *
     * @return null|TaxRateDraftCollection
     */
    public function getRates()
    {
        if (is_null($this->rates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->rates = TaxRateDraftCollection::fromArray($data);
        }

        return $this->rates;
    }

    /**
     * <p>Named TaxRates that the <code>classRates</code> can reference instead of the base <code>rates</code>.
     * Each TaxRate of the ManagedTaxRates requires a base TaxRate in <code>rates</code> for the same <code>country</code> and <code>state</code>.</p>
     *
     *
     * @return null|ManagedTaxRatesDraftCollection
     */
    public function getManagedRates()
    {
        if (is_null($this->managedRates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_MANAGED_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->managedRates = ManagedTaxRatesDraftCollection::fromArray($data);
        }

        return $this->managedRates;
    }

    /**
     * <p>Tax classes of the TaxCategory and the countries and states where each deviates from the base <code>rates</code>.
     * A tax class is applied to a <a href="ctp:api:type:Product">Product</a> or a Product Variant by setting its <code>taxClass</code>.</p>
     *
     *
     * @return null|TaxClassRatesDraftCollection
     */
    public function getClassRates()
    {
        if (is_null($this->classRates)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_CLASS_RATES);
            if (is_null($data)) {
                return null;
            }
            $this->classRates = TaxClassRatesDraftCollection::fromArray($data);
        }

        return $this->classRates;
    }

    /**
     * <p>User-defined unique identifier for the TaxCategory.</p>
     * <p>If the value is used by another TaxCategory in the Project, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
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
     * @param ?string $name
     */
    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    /**
     * @param ?string $description
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * @param ?TaxRateDraftCollection $rates
     */
    public function setRates(?TaxRateDraftCollection $rates): void
    {
        $this->rates = $rates;
    }

    /**
     * @param ?ManagedTaxRatesDraftCollection $managedRates
     */
    public function setManagedRates(?ManagedTaxRatesDraftCollection $managedRates): void
    {
        $this->managedRates = $managedRates;
    }

    /**
     * @param ?TaxClassRatesDraftCollection $classRates
     */
    public function setClassRates(?TaxClassRatesDraftCollection $classRates): void
    {
        $this->classRates = $classRates;
    }

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void
    {
        $this->key = $key;
    }
}
