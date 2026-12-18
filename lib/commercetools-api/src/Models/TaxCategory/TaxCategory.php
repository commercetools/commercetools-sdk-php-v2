<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Api\Models\Common\BaseResource;
use Commercetools\Api\Models\Common\CreatedBy;
use Commercetools\Api\Models\Common\LastModifiedBy;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use DateTimeImmutable;

interface TaxCategory extends BaseResource
{
    public const FIELD_LAST_MODIFIED_BY = 'lastModifiedBy';
    public const FIELD_CREATED_BY = 'createdBy';
    public const FIELD_NAME = 'name';
    public const FIELD_DESCRIPTION = 'description';
    public const FIELD_RATES = 'rates';
    public const FIELD_CLASS_RATES = 'classRates';
    public const FIELD_MANAGED_RATES = 'managedRates';
    public const FIELD_KEY = 'key';

    /**
     * <p>Unique identifier of the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getId();

    /**
     * <p>Current version of the TaxCategory.</p>
     *

     * @return null|int
     */
    public function getVersion();

    /**
     * <p>Date and time (UTC) the TaxCategory was initially created.</p>
     *

     * @return null|DateTimeImmutable
     */
    public function getCreatedAt();

    /**
     * <p>Date and time (UTC) the TaxCategory was last updated.</p>
     *

     * @return null|DateTimeImmutable
     */
    public function getLastModifiedAt();

    /**
     * <p>IDs and references that last modified the TaxCategory.</p>
     *

     * @return null|LastModifiedBy
     */
    public function getLastModifiedBy();

    /**
     * <p>IDs and references that created the TaxCategory.</p>
     *

     * @return null|CreatedBy
     */
    public function getCreatedBy();

    /**
     * <p>Name of the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getName();

    /**
     * <p>Description of the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getDescription();

    /**
     * <p>Tax rates and subrates of states and countries. Each TaxRate in the array has a unique ID.</p>
     *

     * @return null|TaxRateCollection
     */
    public function getRates();

    /**
     * <p>Tax classes of the TaxCategory and the countries and states where each deviates from the base <code>rates</code>.
     * A tax class is applied to a <a href="ctp:api:type:Product">Product</a> or a Product Variant by setting its <code>taxClass</code>.</p>
     *

     * @return null|TaxClassRatesCollection
     */
    public function getClassRates();

    /**
     * <p>Named TaxRates that the <code>classRates</code> can reference instead of the base <code>rates</code>.</p>
     *

     * @return null|ManagedTaxRatesCollection
     */
    public function getManagedRates();

    /**
     * <p>User-defined unique identifier of the TaxCategory.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * @param ?string $id
     */
    public function setId(?string $id): void;

    /**
     * @param ?int $version
     */
    public function setVersion(?int $version): void;

    /**
     * @param ?DateTimeImmutable $createdAt
     */
    public function setCreatedAt(?DateTimeImmutable $createdAt): void;

    /**
     * @param ?DateTimeImmutable $lastModifiedAt
     */
    public function setLastModifiedAt(?DateTimeImmutable $lastModifiedAt): void;

    /**
     * @param ?LastModifiedBy $lastModifiedBy
     */
    public function setLastModifiedBy(?LastModifiedBy $lastModifiedBy): void;

    /**
     * @param ?CreatedBy $createdBy
     */
    public function setCreatedBy(?CreatedBy $createdBy): void;

    /**
     * @param ?string $name
     */
    public function setName(?string $name): void;

    /**
     * @param ?string $description
     */
    public function setDescription(?string $description): void;

    /**
     * @param ?TaxRateCollection $rates
     */
    public function setRates(?TaxRateCollection $rates): void;

    /**
     * @param ?TaxClassRatesCollection $classRates
     */
    public function setClassRates(?TaxClassRatesCollection $classRates): void;

    /**
     * @param ?ManagedTaxRatesCollection $managedRates
     */
    public function setManagedRates(?ManagedTaxRatesCollection $managedRates): void;

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;
}
