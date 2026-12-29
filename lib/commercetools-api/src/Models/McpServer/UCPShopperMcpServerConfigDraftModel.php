<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\Channel\ChannelReference;
use Commercetools\Api\Models\Channel\ChannelReferenceModel;
use Commercetools\Api\Models\Store\StoreKeyReference;
use Commercetools\Api\Models\Store\StoreKeyReferenceModel;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class UCPShopperMcpServerConfigDraftModel extends JsonObjectModel implements UCPShopperMcpServerConfigDraft
{
    public const DISCRIMINATOR_VALUE = 'UCPShopperMCP';
    /**
     *
     * @var ?string
     */
    protected $type;

    /**
     *
     * @var ?string
     */
    protected $majorVersion;

    /**
     *
     * @var ?array
     */
    protected $tools;

    /**
     *
     * @var ?ToolCustomizationCollection
     */
    protected $toolCustomizations;

    /**
     *
     * @var ?McpServerJsonOutputFiltering
     */
    protected $jsonOutputFiltering;

    /**
     *
     * @var ?StoreKeyReference
     */
    protected $store;

    /**
     *
     * @var ?string
     */
    protected $country;

    /**
     *
     * @var ?string
     */
    protected $locale;

    /**
     *
     * @var ?ChannelReference
     */
    protected $distributionChannel;

    /**
     *
     * @var ?ChannelReference
     */
    protected $supplyChannel;

    /**
     *
     * @var ?string
     */
    protected $currencyCode;

    /**
     *
     * @var ?bool
     */
    protected $requireStockForChannel;

    /**
     *
     * @var ?string
     */
    protected $inventoryMode;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $majorVersion = null,
        ?array $tools = null,
        ?ToolCustomizationCollection $toolCustomizations = null,
        ?McpServerJsonOutputFiltering $jsonOutputFiltering = null,
        ?StoreKeyReference $store = null,
        ?string $country = null,
        ?string $locale = null,
        ?ChannelReference $distributionChannel = null,
        ?ChannelReference $supplyChannel = null,
        ?string $currencyCode = null,
        ?bool $requireStockForChannel = null,
        ?string $inventoryMode = null,
        ?string $type = null
    ) {
        $this->majorVersion = $majorVersion;
        $this->tools = $tools;
        $this->toolCustomizations = $toolCustomizations;
        $this->jsonOutputFiltering = $jsonOutputFiltering;
        $this->store = $store;
        $this->country = $country;
        $this->locale = $locale;
        $this->distributionChannel = $distributionChannel;
        $this->supplyChannel = $supplyChannel;
        $this->currencyCode = $currencyCode;
        $this->requireStockForChannel = $requireStockForChannel;
        $this->inventoryMode = $inventoryMode;
        $this->type = $type ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     * <p>MCP Server type. Determines the shape of the configuration and the set of tools available for this MCP Server.</p>
     *
     *
     * @return null|string
     */
    public function getType()
    {
        if (is_null($this->type)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TYPE);
            if (is_null($data)) {
                return null;
            }
            $this->type = (string) $data;
        }

        return $this->type;
    }

    /**
     * <p>Major version of this MCP Server type. The only supported version is <code>v1</code>.</p>
     *
     *
     * @return null|string
     */
    public function getMajorVersion()
    {
        if (is_null($this->majorVersion)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_MAJOR_VERSION);
            if (is_null($data)) {
                return null;
            }
            $this->majorVersion = (string) $data;
        }

        return $this->majorVersion;
    }

    /**
     * <p>List of tools to enable for this MCP Server. See <a href="/dev-tooling/mcp/shopper-mcp#available-tools">Shopper MCP tools</a>.</p>
     *
     *
     * @return null|array
     */
    public function getTools()
    {
        if (is_null($this->tools)) {
            /** @psalm-var ?list<mixed> $data */
            $data = $this->raw(self::FIELD_TOOLS);
            if (is_null($data)) {
                return null;
            }
            $this->tools = $data;
        }

        return $this->tools;
    }

    /**
     * <p>Per-tool customizations applied at <code>tools/list</code> and <code>tools/call</code> time, such as overriding a tool's description or constraining its parameters.</p>
     *
     *
     * @return null|ToolCustomizationCollection
     */
    public function getToolCustomizations()
    {
        if (is_null($this->toolCustomizations)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_TOOL_CUSTOMIZATIONS);
            if (is_null($data)) {
                return null;
            }
            $this->toolCustomizations = ToolCustomizationCollection::fromArray($data);
        }

        return $this->toolCustomizations;
    }

    /**
     * <p>Response field-filtering rules applied to the catalog tool responses. Only <code>fieldPaths</code> are accepted, under <code>redact</code> and <code>drop</code>, and each path must start at <code>products</code> or <code>product</code>. A filter that matches nothing, or that would make a response invalid, is rejected. See <a href="/dev-tooling/mcp/shopper-mcp#trim-catalog-responses">Trim catalog responses</a>.</p>
     *
     *
     * @return null|McpServerJsonOutputFiltering
     */
    public function getJsonOutputFiltering()
    {
        if (is_null($this->jsonOutputFiltering)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_JSON_OUTPUT_FILTERING);
            if (is_null($data)) {
                return null;
            }

            $this->jsonOutputFiltering = McpServerJsonOutputFilteringModel::of($data);
        }

        return $this->jsonOutputFiltering;
    }

    /**
     * <p>The Store this MCP Server's shopper sessions are scoped to. Must reference an existing Store in the Project.</p>
     *
     *
     * @return null|StoreKeyReference
     */
    public function getStore()
    {
        if (is_null($this->store)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_STORE);
            if (is_null($data)) {
                return null;
            }

            $this->store = StoreKeyReferenceModel::of($data);
        }

        return $this->store;
    }

    /**
     * <p>Country shopper sessions run against.</p>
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
     * <p>Locale shopper sessions run against. Must be one of the Store's languages, or one of the Project's languages if the Store restricts none.</p>
     *
     *
     * @return null|string
     */
    public function getLocale()
    {
        if (is_null($this->locale)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_LOCALE);
            if (is_null($data)) {
                return null;
            }
            $this->locale = (string) $data;
        }

        return $this->locale;
    }

    /**
     * <p>Channel used to resolve Prices for shopper sessions. Must belong to the Store, or exist Project-wide with the <code>ProductDistribution</code> role.</p>
     *
     *
     * @return null|ChannelReference
     */
    public function getDistributionChannel()
    {
        if (is_null($this->distributionChannel)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_DISTRIBUTION_CHANNEL);
            if (is_null($data)) {
                return null;
            }

            $this->distributionChannel = ChannelReferenceModel::of($data);
        }

        return $this->distributionChannel;
    }

    /**
     * <p>Channel used to resolve inventory for shopper sessions. Must belong to the Store, or exist Project-wide with the <code>InventorySupply</code> role.</p>
     *
     *
     * @return null|ChannelReference
     */
    public function getSupplyChannel()
    {
        if (is_null($this->supplyChannel)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_SUPPLY_CHANNEL);
            if (is_null($data)) {
                return null;
            }

            $this->supplyChannel = ChannelReferenceModel::of($data);
        }

        return $this->supplyChannel;
    }

    /**
     * <p>Currency shopper sessions run against. Must be one of the Project's configured currencies.</p>
     *
     *
     * @return null|string
     */
    public function getCurrencyCode()
    {
        if (is_null($this->currencyCode)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_CURRENCY_CODE);
            if (is_null($data)) {
                return null;
            }
            $this->currencyCode = (string) $data;
        }

        return $this->currencyCode;
    }

    /**
     * <p>Whether <code>search_catalog</code> requires actual on-hand stock in the resolved supply Channel, instead of merely a carried inventory entry. <code>lookup_catalog</code> and <code>get_product</code> are unaffected either way. Defaults to <code>false</code>.</p>
     *
     *
     * @return null|bool
     */
    public function getRequireStockForChannel()
    {
        if (is_null($this->requireStockForChannel)) {
            /** @psalm-var ?bool $data */
            $data = $this->raw(self::FIELD_REQUIRE_STOCK_FOR_CHANNEL);
            if (is_null($data)) {
                return null;
            }
            $this->requireStockForChannel = (bool) $data;
        }

        return $this->requireStockForChannel;
    }

    /**
     * <p>The <code>inventoryMode</code> that <code>create_cart</code> sets on the carts it creates. <code>update_cart</code> never changes it. Supported values are <code>None</code>, <code>TrackOnly</code>, and <code>ReserveOnOrder</code>. <code>ReserveOnCart</code> is not supported for Shopper MCP and is rejected. If omitted, commercetools applies its default, <code>None</code>.</p>
     *
     *
     * @return null|string
     */
    public function getInventoryMode()
    {
        if (is_null($this->inventoryMode)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_INVENTORY_MODE);
            if (is_null($data)) {
                return null;
            }
            $this->inventoryMode = (string) $data;
        }

        return $this->inventoryMode;
    }


    /**
     * @param ?string $majorVersion
     */
    public function setMajorVersion(?string $majorVersion): void
    {
        $this->majorVersion = $majorVersion;
    }

    /**
     * @param ?array $tools
     */
    public function setTools(?array $tools): void
    {
        $this->tools = $tools;
    }

    /**
     * @param ?ToolCustomizationCollection $toolCustomizations
     */
    public function setToolCustomizations(?ToolCustomizationCollection $toolCustomizations): void
    {
        $this->toolCustomizations = $toolCustomizations;
    }

    /**
     * @param ?McpServerJsonOutputFiltering $jsonOutputFiltering
     */
    public function setJsonOutputFiltering(?McpServerJsonOutputFiltering $jsonOutputFiltering): void
    {
        $this->jsonOutputFiltering = $jsonOutputFiltering;
    }

    /**
     * @param ?StoreKeyReference $store
     */
    public function setStore(?StoreKeyReference $store): void
    {
        $this->store = $store;
    }

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }

    /**
     * @param ?string $locale
     */
    public function setLocale(?string $locale): void
    {
        $this->locale = $locale;
    }

    /**
     * @param ?ChannelReference $distributionChannel
     */
    public function setDistributionChannel(?ChannelReference $distributionChannel): void
    {
        $this->distributionChannel = $distributionChannel;
    }

    /**
     * @param ?ChannelReference $supplyChannel
     */
    public function setSupplyChannel(?ChannelReference $supplyChannel): void
    {
        $this->supplyChannel = $supplyChannel;
    }

    /**
     * @param ?string $currencyCode
     */
    public function setCurrencyCode(?string $currencyCode): void
    {
        $this->currencyCode = $currencyCode;
    }

    /**
     * @param ?bool $requireStockForChannel
     */
    public function setRequireStockForChannel(?bool $requireStockForChannel): void
    {
        $this->requireStockForChannel = $requireStockForChannel;
    }

    /**
     * @param ?string $inventoryMode
     */
    public function setInventoryMode(?string $inventoryMode): void
    {
        $this->inventoryMode = $inventoryMode;
    }
}
