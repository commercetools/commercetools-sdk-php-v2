<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\Channel\ChannelReference;
use Commercetools\Api\Models\Channel\ChannelReferenceBuilder;
use Commercetools\Api\Models\Store\StoreKeyReference;
use Commercetools\Api\Models\Store\StoreKeyReferenceBuilder;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<UCPShopperMcpServerConfigDraft>
 */
final class UCPShopperMcpServerConfigDraftBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $majorVersion;

    /**

     * @var ?array
     */
    private $tools;

    /**

     * @var ?ToolCustomizationCollection
     */
    private $toolCustomizations;

    /**

     * @var null|McpServerJsonOutputFiltering|McpServerJsonOutputFilteringBuilder
     */
    private $jsonOutputFiltering;

    /**

     * @var null|StoreKeyReference|StoreKeyReferenceBuilder
     */
    private $store;

    /**

     * @var ?string
     */
    private $country;

    /**

     * @var ?string
     */
    private $locale;

    /**

     * @var null|ChannelReference|ChannelReferenceBuilder
     */
    private $distributionChannel;

    /**

     * @var null|ChannelReference|ChannelReferenceBuilder
     */
    private $supplyChannel;

    /**

     * @var ?string
     */
    private $currencyCode;

    /**

     * @var ?bool
     */
    private $requireStockForChannel;

    /**

     * @var ?string
     */
    private $inventoryMode;

    /**
     * <p>Major version of this MCP Server type. The only supported version is <code>v1</code>.</p>
     *

     * @return null|string
     */
    public function getMajorVersion()
    {
        return $this->majorVersion;
    }

    /**
     * <p>List of tools to enable for this MCP Server. See <a href="/dev-tooling/mcp/shopper-mcp#available-tools">Shopper MCP tools</a>.</p>
     *

     * @return null|array
     */
    public function getTools()
    {
        return $this->tools;
    }

    /**
     * <p>Per-tool customizations applied at <code>tools/list</code> and <code>tools/call</code> time, such as overriding a tool's description or constraining its parameters.</p>
     *

     * @return null|ToolCustomizationCollection
     */
    public function getToolCustomizations()
    {
        return $this->toolCustomizations;
    }

    /**
     * <p>Response field-filtering rules applied to the catalog tool responses. Only <code>fieldPaths</code> are accepted, under <code>redact</code> and <code>drop</code>, and each path must start at <code>products</code> or <code>product</code>. A filter that matches nothing, or that would make a response invalid, is rejected. See <a href="/dev-tooling/mcp/shopper-mcp#trim-catalog-responses">Trim catalog responses</a>.</p>
     *

     * @return null|McpServerJsonOutputFiltering
     */
    public function getJsonOutputFiltering()
    {
        return $this->jsonOutputFiltering instanceof McpServerJsonOutputFilteringBuilder ? $this->jsonOutputFiltering->build() : $this->jsonOutputFiltering;
    }

    /**
     * <p>The Store this MCP Server's shopper sessions are scoped to. Must reference an existing Store in the Project.</p>
     *

     * @return null|StoreKeyReference
     */
    public function getStore()
    {
        return $this->store instanceof StoreKeyReferenceBuilder ? $this->store->build() : $this->store;
    }

    /**
     * <p>Country shopper sessions run against.</p>
     *

     * @return null|string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * <p>Locale shopper sessions run against. Must be one of the Store's languages, or one of the Project's languages if the Store restricts none.</p>
     *

     * @return null|string
     */
    public function getLocale()
    {
        return $this->locale;
    }

    /**
     * <p>Channel used to resolve Prices for shopper sessions. Must belong to the Store, or exist Project-wide with the <code>ProductDistribution</code> role.</p>
     *

     * @return null|ChannelReference
     */
    public function getDistributionChannel()
    {
        return $this->distributionChannel instanceof ChannelReferenceBuilder ? $this->distributionChannel->build() : $this->distributionChannel;
    }

    /**
     * <p>Channel used to resolve inventory for shopper sessions. Must belong to the Store, or exist Project-wide with the <code>InventorySupply</code> role.</p>
     *

     * @return null|ChannelReference
     */
    public function getSupplyChannel()
    {
        return $this->supplyChannel instanceof ChannelReferenceBuilder ? $this->supplyChannel->build() : $this->supplyChannel;
    }

    /**
     * <p>Currency shopper sessions run against. Must be one of the Project's configured currencies.</p>
     *

     * @return null|string
     */
    public function getCurrencyCode()
    {
        return $this->currencyCode;
    }

    /**
     * <p>Whether <code>search_catalog</code> requires actual on-hand stock in the resolved supply Channel, instead of merely a carried inventory entry. <code>lookup_catalog</code> and <code>get_product</code> are unaffected either way. Defaults to <code>false</code>.</p>
     *

     * @return null|bool
     */
    public function getRequireStockForChannel()
    {
        return $this->requireStockForChannel;
    }

    /**
     * <p>The <code>inventoryMode</code> that <code>create_cart</code> sets on the carts it creates. <code>update_cart</code> never changes it. Supported values are <code>None</code>, <code>TrackOnly</code>, and <code>ReserveOnOrder</code>. <code>ReserveOnCart</code> is not supported for Shopper MCP and is rejected. If omitted, commercetools applies its default, <code>None</code>.</p>
     *

     * @return null|string
     */
    public function getInventoryMode()
    {
        return $this->inventoryMode;
    }

    /**
     * @param ?string $majorVersion
     * @return $this
     */
    public function withMajorVersion(?string $majorVersion)
    {
        $this->majorVersion = $majorVersion;

        return $this;
    }

    /**
     * @param ?array $tools
     * @return $this
     */
    public function withTools(?array $tools)
    {
        $this->tools = $tools;

        return $this;
    }

    /**
     * @param ?ToolCustomizationCollection $toolCustomizations
     * @return $this
     */
    public function withToolCustomizations(?ToolCustomizationCollection $toolCustomizations)
    {
        $this->toolCustomizations = $toolCustomizations;

        return $this;
    }

    /**
     * @param ?McpServerJsonOutputFiltering $jsonOutputFiltering
     * @return $this
     */
    public function withJsonOutputFiltering(?McpServerJsonOutputFiltering $jsonOutputFiltering)
    {
        $this->jsonOutputFiltering = $jsonOutputFiltering;

        return $this;
    }

    /**
     * @param ?StoreKeyReference $store
     * @return $this
     */
    public function withStore(?StoreKeyReference $store)
    {
        $this->store = $store;

        return $this;
    }

    /**
     * @param ?string $country
     * @return $this
     */
    public function withCountry(?string $country)
    {
        $this->country = $country;

        return $this;
    }

    /**
     * @param ?string $locale
     * @return $this
     */
    public function withLocale(?string $locale)
    {
        $this->locale = $locale;

        return $this;
    }

    /**
     * @param ?ChannelReference $distributionChannel
     * @return $this
     */
    public function withDistributionChannel(?ChannelReference $distributionChannel)
    {
        $this->distributionChannel = $distributionChannel;

        return $this;
    }

    /**
     * @param ?ChannelReference $supplyChannel
     * @return $this
     */
    public function withSupplyChannel(?ChannelReference $supplyChannel)
    {
        $this->supplyChannel = $supplyChannel;

        return $this;
    }

    /**
     * @param ?string $currencyCode
     * @return $this
     */
    public function withCurrencyCode(?string $currencyCode)
    {
        $this->currencyCode = $currencyCode;

        return $this;
    }

    /**
     * @param ?bool $requireStockForChannel
     * @return $this
     */
    public function withRequireStockForChannel(?bool $requireStockForChannel)
    {
        $this->requireStockForChannel = $requireStockForChannel;

        return $this;
    }

    /**
     * @param ?string $inventoryMode
     * @return $this
     */
    public function withInventoryMode(?string $inventoryMode)
    {
        $this->inventoryMode = $inventoryMode;

        return $this;
    }

    /**
     * @deprecated use withJsonOutputFiltering() instead
     * @return $this
     */
    public function withJsonOutputFilteringBuilder(?McpServerJsonOutputFilteringBuilder $jsonOutputFiltering)
    {
        $this->jsonOutputFiltering = $jsonOutputFiltering;

        return $this;
    }

    /**
     * @deprecated use withStore() instead
     * @return $this
     */
    public function withStoreBuilder(?StoreKeyReferenceBuilder $store)
    {
        $this->store = $store;

        return $this;
    }

    /**
     * @deprecated use withDistributionChannel() instead
     * @return $this
     */
    public function withDistributionChannelBuilder(?ChannelReferenceBuilder $distributionChannel)
    {
        $this->distributionChannel = $distributionChannel;

        return $this;
    }

    /**
     * @deprecated use withSupplyChannel() instead
     * @return $this
     */
    public function withSupplyChannelBuilder(?ChannelReferenceBuilder $supplyChannel)
    {
        $this->supplyChannel = $supplyChannel;

        return $this;
    }

    public function build(): UCPShopperMcpServerConfigDraft
    {
        return new UCPShopperMcpServerConfigDraftModel(
            $this->majorVersion,
            $this->tools,
            $this->toolCustomizations,
            $this->jsonOutputFiltering instanceof McpServerJsonOutputFilteringBuilder ? $this->jsonOutputFiltering->build() : $this->jsonOutputFiltering,
            $this->store instanceof StoreKeyReferenceBuilder ? $this->store->build() : $this->store,
            $this->country,
            $this->locale,
            $this->distributionChannel instanceof ChannelReferenceBuilder ? $this->distributionChannel->build() : $this->distributionChannel,
            $this->supplyChannel instanceof ChannelReferenceBuilder ? $this->supplyChannel->build() : $this->supplyChannel,
            $this->currencyCode,
            $this->requireStockForChannel,
            $this->inventoryMode
        );
    }

    public static function of(): UCPShopperMcpServerConfigDraftBuilder
    {
        return new self();
    }
}
