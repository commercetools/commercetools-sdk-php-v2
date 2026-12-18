<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Api\Models\Message\MessagesConfiguration;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use DateTimeImmutable;

interface Project extends JsonObject
{
    public const FIELD_VERSION = 'version';
    public const FIELD_KEY = 'key';
    public const FIELD_NAME = 'name';
    public const FIELD_COUNTRIES = 'countries';
    public const FIELD_CURRENCIES = 'currencies';
    public const FIELD_LANGUAGES = 'languages';
    public const FIELD_CREATED_AT = 'createdAt';
    public const FIELD_TRIAL_UNTIL = 'trialUntil';
    public const FIELD_MESSAGES = 'messages';
    public const FIELD_CARTS = 'carts';
    public const FIELD_SHOPPING_LISTS = 'shoppingLists';
    public const FIELD_SHIPPING_RATE_INPUT_TYPE = 'shippingRateInputType';
    public const FIELD_EXTERNAL_O_AUTH = 'externalOAuth';
    public const FIELD_EXTERNAL_IDP_SETTINGS = 'externalIdpSettings';
    public const FIELD_SEARCH_INDEXING = 'searchIndexing';
    public const FIELD_BUSINESS_UNITS = 'businessUnits';
    public const FIELD_INVENTORY = 'inventory';
    public const FIELD_DISCOUNTS = 'discounts';
    public const FIELD_PRODUCT_CATALOG_MODEL = 'productCatalogModel';

    /**
     * <p>Current version of the Project.</p>
     *

     * @return null|int
     */
    public function getVersion();

    /**
     * <p>User-defined unique identifier of the Project.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>Name of the Project.</p>
     *

     * @return null|string
     */
    public function getName();

    /**
     * <p>Country code of the geographic location.</p>
     *

     * @return null|array
     */
    public function getCountries();

    /**
     * <p>Currency code of the country. A Project must have at least one currency.</p>
     *

     * @return null|array
     */
    public function getCurrencies();

    /**
     * <p>Language of the country. A Project must have at least one language.</p>
     *

     * @return null|array
     */
    public function getLanguages();

    /**
     * <p>Date and time (UTC) the Project was initially created.</p>
     *

     * @return null|DateTimeImmutable
     */
    public function getCreatedAt();

    /**
     * <p>Date in YYYY-MM format specifying when the trial period for the Project ends. Only present on Projects in trial period.</p>
     *

     * @return null|string
     */
    public function getTrialUntil();

    /**
     * <p>Holds the configuration for the <a href="/api/projects/messages">Messages Query</a> feature.</p>
     *

     * @return null|MessagesConfiguration
     */
    public function getMessages();

    /**
     * <p>Holds the configuration for the <a href="/api/projects/carts">Carts</a> feature.</p>
     *

     * @return null|CartsConfiguration
     */
    public function getCarts();

    /**
     * <p>Holds the configuration for the <a href="/api/projects/shoppingLists">Shopping Lists</a> feature.</p>
     *

     * @return null|ShoppingListsConfiguration
     */
    public function getShoppingLists();

    /**
     * <p>Holds the configuration for the <a href="ctp:api:type:ShippingRatePriceTier">tiered shipping rates</a> feature.</p>
     *

     * @return null|ShippingRateInputType
     */
    public function getShippingRateInputType();

    /**
     * <p>Represents a RFC 7662 compliant <a href="https://datatracker.ietf.org/doc/html/rfc7662">OAuth 2.0 Token Introspection</a> endpoint.</p>
     *

     * @return null|ExternalOAuth
     */
    public function getExternalOAuth();

    /**
     * <p>Settings of an external OpenID Connect identity provider.</p>
     *

     * @return null|ExternalIdpSettings
     */
    public function getExternalIdpSettings();

    /**
     * <p>Controls indexing of resources to be provided on high performance read-only search endpoints.</p>
     *

     * @return null|SearchIndexingConfiguration
     */
    public function getSearchIndexing();

    /**
     * <p>Holds configuration specific to <a href="ctp:api:type:BusinessUnit">Business Units</a>.</p>
     *

     * @return null|BusinessUnitConfiguration
     */
    public function getBusinessUnits();

    /**
     * <p>Holds configuration specific to inventory.</p>
     *

     * @return null|InventoryConfiguration
     */
    public function getInventory();

    /**
     * <p>Holds configuration specific to discounts, including how Product and Cart Discounts are combined in every Cart of the Project.</p>
     *

     * @return null|DiscountsConfiguration
     */
    public function getDiscounts();

    /**
     * <p>Determines how Product Variants are managed in the Project.</p>
     * <p>The <code>x-catalog-model</code> request header can override the effective Catalog model for a single request to resources that resolve Variant data, such as Carts, Orders, and Shopping Lists, independent of the Project's configured Catalog model. Use it during <a href="/guides/migration-guides/modular-catalog-migration">migration</a> to test Modular Catalog behavior on selected requests before changing the Project's configured Catalog model. It is intended as a migration aid, not as a permanent substitute for the Project configuration. It has no effect on Product update actions.</p>
     *

     * @return null|string
     */
    public function getProductCatalogModel();

    /**
     * @param ?int $version
     */
    public function setVersion(?int $version): void;

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;

    /**
     * @param ?string $name
     */
    public function setName(?string $name): void;

    /**
     * @param ?array $countries
     */
    public function setCountries(?array $countries): void;

    /**
     * @param ?array $currencies
     */
    public function setCurrencies(?array $currencies): void;

    /**
     * @param ?array $languages
     */
    public function setLanguages(?array $languages): void;

    /**
     * @param ?DateTimeImmutable $createdAt
     */
    public function setCreatedAt(?DateTimeImmutable $createdAt): void;

    /**
     * @param ?string $trialUntil
     */
    public function setTrialUntil(?string $trialUntil): void;

    /**
     * @param ?MessagesConfiguration $messages
     */
    public function setMessages(?MessagesConfiguration $messages): void;

    /**
     * @param ?CartsConfiguration $carts
     */
    public function setCarts(?CartsConfiguration $carts): void;

    /**
     * @param ?ShoppingListsConfiguration $shoppingLists
     */
    public function setShoppingLists(?ShoppingListsConfiguration $shoppingLists): void;

    /**
     * @param ?ShippingRateInputType $shippingRateInputType
     */
    public function setShippingRateInputType(?ShippingRateInputType $shippingRateInputType): void;

    /**
     * @param ?ExternalOAuth $externalOAuth
     */
    public function setExternalOAuth(?ExternalOAuth $externalOAuth): void;

    /**
     * @param ?ExternalIdpSettings $externalIdpSettings
     */
    public function setExternalIdpSettings(?ExternalIdpSettings $externalIdpSettings): void;

    /**
     * @param ?SearchIndexingConfiguration $searchIndexing
     */
    public function setSearchIndexing(?SearchIndexingConfiguration $searchIndexing): void;

    /**
     * @param ?BusinessUnitConfiguration $businessUnits
     */
    public function setBusinessUnits(?BusinessUnitConfiguration $businessUnits): void;

    /**
     * @param ?InventoryConfiguration $inventory
     */
    public function setInventory(?InventoryConfiguration $inventory): void;

    /**
     * @param ?DiscountsConfiguration $discounts
     */
    public function setDiscounts(?DiscountsConfiguration $discounts): void;

    /**
     * @param ?string $productCatalogModel
     */
    public function setProductCatalogModel(?string $productCatalogModel): void;
}
