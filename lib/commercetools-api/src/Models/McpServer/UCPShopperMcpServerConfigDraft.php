<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\Channel\ChannelReference;
use Commercetools\Api\Models\Store\StoreKeyReference;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface UCPShopperMcpServerConfigDraft extends McpServerConfigDraft
{
    public const FIELD_MAJOR_VERSION = 'majorVersion';
    public const FIELD_TOOLS = 'tools';
    public const FIELD_TOOL_CUSTOMIZATIONS = 'toolCustomizations';
    public const FIELD_JSON_OUTPUT_FILTERING = 'jsonOutputFiltering';
    public const FIELD_STORE = 'store';
    public const FIELD_COUNTRY = 'country';
    public const FIELD_LOCALE = 'locale';
    public const FIELD_DISTRIBUTION_CHANNEL = 'distributionChannel';
    public const FIELD_SUPPLY_CHANNEL = 'supplyChannel';
    public const FIELD_CURRENCY_CODE = 'currencyCode';
    public const FIELD_REQUIRE_STOCK_FOR_CHANNEL = 'requireStockForChannel';
    public const FIELD_INVENTORY_MODE = 'inventoryMode';

    /**
     * <p>Major version of this MCP Server type. The only supported version is <code>v1</code>.</p>
     *

     * @return null|string
     */
    public function getMajorVersion();

    /**
     * <p>List of tools to enable for this MCP Server. See <a href="/dev-tooling/mcp/shopper-mcp#available-tools">Shopper MCP tools</a>.</p>
     *

     * @return null|array
     */
    public function getTools();

    /**
     * <p>Per-tool customizations applied at <code>tools/list</code> and <code>tools/call</code> time, such as overriding a tool's description or constraining its parameters.</p>
     *

     * @return null|ToolCustomizationCollection
     */
    public function getToolCustomizations();

    /**
     * <p>Response field-filtering rules applied to the catalog tool responses. Only <code>fieldPaths</code> are accepted, under <code>redact</code> and <code>drop</code>, and each path must start at <code>products</code> or <code>product</code>. A filter that matches nothing, or that would make a response invalid, is rejected. See <a href="/dev-tooling/mcp/shopper-mcp#trim-catalog-responses">Trim catalog responses</a>.</p>
     *

     * @return null|McpServerJsonOutputFiltering
     */
    public function getJsonOutputFiltering();

    /**
     * <p>The Store this MCP Server's shopper sessions are scoped to. Must reference an existing Store in the Project.</p>
     *

     * @return null|StoreKeyReference
     */
    public function getStore();

    /**
     * <p>Country shopper sessions run against.</p>
     *

     * @return null|string
     */
    public function getCountry();

    /**
     * <p>Locale shopper sessions run against. Must be one of the Store's languages, or one of the Project's languages if the Store restricts none.</p>
     *

     * @return null|string
     */
    public function getLocale();

    /**
     * <p>Channel used to resolve Prices for shopper sessions. Must belong to the Store, or exist Project-wide with the <code>ProductDistribution</code> role.</p>
     *

     * @return null|ChannelReference
     */
    public function getDistributionChannel();

    /**
     * <p>Channel used to resolve inventory for shopper sessions. Must belong to the Store, or exist Project-wide with the <code>InventorySupply</code> role.</p>
     *

     * @return null|ChannelReference
     */
    public function getSupplyChannel();

    /**
     * <p>Currency shopper sessions run against. Must be one of the Project's configured currencies.</p>
     *

     * @return null|string
     */
    public function getCurrencyCode();

    /**
     * <p>Whether <code>search_catalog</code> requires actual on-hand stock in the resolved supply Channel, instead of merely a carried inventory entry. <code>lookup_catalog</code> and <code>get_product</code> are unaffected either way. Defaults to <code>false</code>.</p>
     *

     * @return null|bool
     */
    public function getRequireStockForChannel();

    /**
     * <p>The <code>inventoryMode</code> that <code>create_cart</code> sets on the carts it creates. <code>update_cart</code> never changes it. Supported values are <code>None</code>, <code>TrackOnly</code>, and <code>ReserveOnOrder</code>. <code>ReserveOnCart</code> is not supported for Shopper MCP and is rejected. If omitted, commercetools applies its default, <code>None</code>.</p>
     *

     * @return null|string
     */
    public function getInventoryMode();

    /**
     * @param ?string $majorVersion
     */
    public function setMajorVersion(?string $majorVersion): void;

    /**
     * @param ?array $tools
     */
    public function setTools(?array $tools): void;

    /**
     * @param ?ToolCustomizationCollection $toolCustomizations
     */
    public function setToolCustomizations(?ToolCustomizationCollection $toolCustomizations): void;

    /**
     * @param ?McpServerJsonOutputFiltering $jsonOutputFiltering
     */
    public function setJsonOutputFiltering(?McpServerJsonOutputFiltering $jsonOutputFiltering): void;

    /**
     * @param ?StoreKeyReference $store
     */
    public function setStore(?StoreKeyReference $store): void;

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void;

    /**
     * @param ?string $locale
     */
    public function setLocale(?string $locale): void;

    /**
     * @param ?ChannelReference $distributionChannel
     */
    public function setDistributionChannel(?ChannelReference $distributionChannel): void;

    /**
     * @param ?ChannelReference $supplyChannel
     */
    public function setSupplyChannel(?ChannelReference $supplyChannel): void;

    /**
     * @param ?string $currencyCode
     */
    public function setCurrencyCode(?string $currencyCode): void;

    /**
     * @param ?bool $requireStockForChannel
     */
    public function setRequireStockForChannel(?bool $requireStockForChannel): void;

    /**
     * @param ?string $inventoryMode
     */
    public function setInventoryMode(?string $inventoryMode): void;
}
