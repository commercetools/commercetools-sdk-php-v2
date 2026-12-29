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
 * @implements Builder<TaxCategoryDraft>
 */
final class TaxCategoryDraftBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $name;

    /**

     * @var ?string
     */
    private $description;

    /**

     * @var ?TaxRateDraftCollection
     */
    private $rates;

    /**

     * @var ?ManagedTaxRatesDraftCollection
     */
    private $managedRates;

    /**

     * @var ?TaxClassRatesDraftCollection
     */
    private $classRates;

    /**

     * @var ?string
     */
    private $key;

    /**
     * <p>Name of the TaxCategory.</p>
     * <p>If the provided name is used by another TaxCategory in the Project, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * <p>Description of the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * <p>Tax rates and subrates of states and countries.</p>
     *

     * @return null|TaxRateDraftCollection
     */
    public function getRates()
    {
        return $this->rates;
    }

    /**
     * <p>Named TaxRates that the <code>classRates</code> can reference instead of the base <code>rates</code>.
     * Each TaxRate of the ManagedTaxRates requires a base TaxRate in <code>rates</code> for the same <code>country</code> and <code>state</code>.</p>
     *

     * @return null|ManagedTaxRatesDraftCollection
     */
    public function getManagedRates()
    {
        return $this->managedRates;
    }

    /**
     * <p>Tax classes of the TaxCategory and the countries and states where each deviates from the base <code>rates</code>.
     * A tax class is applied to a <a href="ctp:api:type:Product">Product</a> or a Product Variant by setting its <code>taxClass</code>.</p>
     *

     * @return null|TaxClassRatesDraftCollection
     */
    public function getClassRates()
    {
        return $this->classRates;
    }

    /**
     * <p>User-defined unique identifier for the TaxCategory.</p>
     * <p>If the value is used by another TaxCategory in the Project, a <a href="ctp:api:type:DuplicateFieldError">DuplicateField</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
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
     * @param ?string $description
     * @return $this
     */
    public function withDescription(?string $description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @param ?TaxRateDraftCollection $rates
     * @return $this
     */
    public function withRates(?TaxRateDraftCollection $rates)
    {
        $this->rates = $rates;

        return $this;
    }

    /**
     * @param ?ManagedTaxRatesDraftCollection $managedRates
     * @return $this
     */
    public function withManagedRates(?ManagedTaxRatesDraftCollection $managedRates)
    {
        $this->managedRates = $managedRates;

        return $this;
    }

    /**
     * @param ?TaxClassRatesDraftCollection $classRates
     * @return $this
     */
    public function withClassRates(?TaxClassRatesDraftCollection $classRates)
    {
        $this->classRates = $classRates;

        return $this;
    }

    /**
     * @param ?string $key
     * @return $this
     */
    public function withKey(?string $key)
    {
        $this->key = $key;

        return $this;
    }


    public function build(): TaxCategoryDraft
    {
        return new TaxCategoryDraftModel(
            $this->name,
            $this->description,
            $this->rates,
            $this->managedRates,
            $this->classRates,
            $this->key
        );
    }

    public static function of(): TaxCategoryDraftBuilder
    {
        return new self();
    }
}
