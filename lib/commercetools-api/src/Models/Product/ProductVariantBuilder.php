<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Product;

use Commercetools\Api\Models\Common\AssetCollection;
use Commercetools\Api\Models\Common\ImageCollection;
use Commercetools\Api\Models\Common\Price;
use Commercetools\Api\Models\Common\PriceBuilder;
use Commercetools\Api\Models\Common\PriceCollection;
use Commercetools\Api\Models\Common\ScopedPrice;
use Commercetools\Api\Models\Common\ScopedPriceBuilder;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ProductVariant>
 */
final class ProductVariantBuilder implements Builder
{
    /**

     * @var ?int
     */
    private $id;

    /**

     * @var ?string
     */
    private $sku;

    /**

     * @var ?string
     */
    private $key;

    /**

     * @var ?PriceCollection
     */
    private $prices;

    /**

     * @var ?AttributeCollection
     */
    private $attributes;

    /**

     * @var null|Price|PriceBuilder
     */
    private $price;

    /**

     * @var ?string
     */
    private $taxClass;

    /**

     * @var ?ImageCollection
     */
    private $images;

    /**

     * @var ?AssetCollection
     */
    private $assets;

    /**

     * @var null|ProductVariantAvailability|ProductVariantAvailabilityBuilder
     */
    private $availability;

    /**

     * @var ?bool
     */
    private $isMatchingVariant;

    /**

     * @var null|ScopedPrice|ScopedPriceBuilder
     */
    private $scopedPrice;

    /**

     * @var ?bool
     */
    private $scopedPriceDiscounted;

    /**

     * @var ?PriceCollection
     */
    private $recurrencePrices;

    /**
     * <p>A unique, sequential identifier of the Product Variant within the Product.</p>
     *

     * @return null|int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * <p>User-defined SKU of the Product Variant. Unique across all ProductVariants in a Project.</p>
     *

     * @return null|string
     */
    public function getSku()
    {
        return $this->sku;
    }

    /**
     * <p>User-defined identifier of the ProductVariant. Unique among ProductVariants in the same Product.</p>
     * <p>This is different from <a href="ctp:api:type:Product">Product</a> <code>key</code>.</p>
     *

     * @return null|string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * <p>If the Product is <a href="/api/projects/productProjections#projection-by-store">projected by Store</a>, this field only contains Embedded Prices that are valid for that Store.</p>
     * <p>Cannot contain two Embedded Prices with the same scopes (currency, country, Customer Group, Channel, <code>validFrom</code> and <code>validUntil</code>).</p>
     *

     * @return null|PriceCollection
     */
    public function getPrices()
    {
        return $this->prices;
    }

    /**
     * <p>Variant Attributes according to the respective <a href="ctp:api:type:AttributeDefinition">AttributeDefinition</a>.</p>
     *

     * @return null|AttributeCollection
     */
    public function getAttributes()
    {
        return $this->attributes;
    }

    /**
     * <p>Only present when <a href="/api/pricing-and-discounts-apis-overview#price-selection-in-api-responses">price selection</a> is applied.
     * Cannot be used in a <a href="/api/predicates/query">Query Predicate</a>.</p>
     *

     * @return null|Price
     */
    public function getPrice()
    {
        return $this->price instanceof PriceBuilder ? $this->price->build() : $this->price;
    }

    /**
     * <p>Key of the tax class of the ProductVariant, as defined in the <code>classRates</code> of the <code>taxCategory</code> of the Product. Overrides the <code>taxClass</code> of the Product.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
    }

    /**
     * <p>Images of the Product Variant.</p>
     *

     * @return null|ImageCollection
     */
    public function getImages()
    {
        return $this->images;
    }

    /**
     * <p>Media assets of the Product Variant.</p>
     *

     * @return null|AssetCollection
     */
    public function getAssets()
    {
        return $this->assets;
    }

    /**
     * <p>Set if the Product Variant is tracked by <a href="ctp:api:type:InventoryEntry">Inventory</a>.
     * Can be used as an optimization to reduce calls to the Inventory service.
     * May not contain the latest Inventory State (it is <a href="/general-concepts#eventual-consistency">eventually consistent</a>).</p>
     *

     * @return null|ProductVariantAvailability
     */
    public function getAvailability()
    {
        return $this->availability instanceof ProductVariantAvailabilityBuilder ? $this->availability->build() : $this->availability;
    }

    /**
     * <p>Whether the Product Variant matches the search query.
     * Only available in response to a <a href="/api/projects/product-projection-search">Product Projection Search</a> request.</p>
     *

     * @return null|bool
     */
    public function getIsMatchingVariant()
    {
        return $this->isMatchingVariant;
    }

    /**
     * <p>Only available in response to a <a href="/api/projects/product-projection-search">Product Projection Search</a> request
     * with <a href="/api/projects/productProjections#product-price-selection">Product price selection</a>.
     * Can be used to sort, <a href="ctp:api:type:ProductProjectionSearchFilterScopedPrice">filter</a>, and facet.</p>
     *

     * @return null|ScopedPrice
     */
    public function getScopedPrice()
    {
        return $this->scopedPrice instanceof ScopedPriceBuilder ? $this->scopedPrice->build() : $this->scopedPrice;
    }

    /**
     * <p>Only available in response to a <a href="/api/projects/product-projection-search">Product Projection Search</a> request
     * with <a href="/api/projects/productProjections#product-price-selection">Product price selection</a>.</p>
     *

     * @return null|bool
     */
    public function getScopedPriceDiscounted()
    {
        return $this->scopedPriceDiscounted;
    }

    /**
     * <p>Only available when <a href="/api/projects/productProjections#product-price-selection">Product price selection</a> is used.
     * Cannot be used in a <a href="/api/predicates/query">Query Predicate</a>.</p>
     *

     * @return null|PriceCollection
     */
    public function getRecurrencePrices()
    {
        return $this->recurrencePrices;
    }

    /**
     * @param ?int $id
     * @return $this
     */
    public function withId(?int $id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @param ?string $sku
     * @return $this
     */
    public function withSku(?string $sku)
    {
        $this->sku = $sku;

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

    /**
     * @param ?PriceCollection $prices
     * @return $this
     */
    public function withPrices(?PriceCollection $prices)
    {
        $this->prices = $prices;

        return $this;
    }

    /**
     * @param ?AttributeCollection $attributes
     * @return $this
     */
    public function withAttributes(?AttributeCollection $attributes)
    {
        $this->attributes = $attributes;

        return $this;
    }

    /**
     * @param ?Price $price
     * @return $this
     */
    public function withPrice(?Price $price)
    {
        $this->price = $price;

        return $this;
    }

    /**
     * @param ?string $taxClass
     * @return $this
     */
    public function withTaxClass(?string $taxClass)
    {
        $this->taxClass = $taxClass;

        return $this;
    }

    /**
     * @param ?ImageCollection $images
     * @return $this
     */
    public function withImages(?ImageCollection $images)
    {
        $this->images = $images;

        return $this;
    }

    /**
     * @param ?AssetCollection $assets
     * @return $this
     */
    public function withAssets(?AssetCollection $assets)
    {
        $this->assets = $assets;

        return $this;
    }

    /**
     * @param ?ProductVariantAvailability $availability
     * @return $this
     */
    public function withAvailability(?ProductVariantAvailability $availability)
    {
        $this->availability = $availability;

        return $this;
    }

    /**
     * @param ?bool $isMatchingVariant
     * @return $this
     */
    public function withIsMatchingVariant(?bool $isMatchingVariant)
    {
        $this->isMatchingVariant = $isMatchingVariant;

        return $this;
    }

    /**
     * @param ?ScopedPrice $scopedPrice
     * @return $this
     */
    public function withScopedPrice(?ScopedPrice $scopedPrice)
    {
        $this->scopedPrice = $scopedPrice;

        return $this;
    }

    /**
     * @param ?bool $scopedPriceDiscounted
     * @return $this
     */
    public function withScopedPriceDiscounted(?bool $scopedPriceDiscounted)
    {
        $this->scopedPriceDiscounted = $scopedPriceDiscounted;

        return $this;
    }

    /**
     * @param ?PriceCollection $recurrencePrices
     * @return $this
     */
    public function withRecurrencePrices(?PriceCollection $recurrencePrices)
    {
        $this->recurrencePrices = $recurrencePrices;

        return $this;
    }

    /**
     * @deprecated use withPrice() instead
     * @return $this
     */
    public function withPriceBuilder(?PriceBuilder $price)
    {
        $this->price = $price;

        return $this;
    }

    /**
     * @deprecated use withAvailability() instead
     * @return $this
     */
    public function withAvailabilityBuilder(?ProductVariantAvailabilityBuilder $availability)
    {
        $this->availability = $availability;

        return $this;
    }

    /**
     * @deprecated use withScopedPrice() instead
     * @return $this
     */
    public function withScopedPriceBuilder(?ScopedPriceBuilder $scopedPrice)
    {
        $this->scopedPrice = $scopedPrice;

        return $this;
    }

    public function build(): ProductVariant
    {
        return new ProductVariantModel(
            $this->id,
            $this->sku,
            $this->key,
            $this->prices,
            $this->attributes,
            $this->price instanceof PriceBuilder ? $this->price->build() : $this->price,
            $this->taxClass,
            $this->images,
            $this->assets,
            $this->availability instanceof ProductVariantAvailabilityBuilder ? $this->availability->build() : $this->availability,
            $this->isMatchingVariant,
            $this->scopedPrice instanceof ScopedPriceBuilder ? $this->scopedPrice->build() : $this->scopedPrice,
            $this->scopedPriceDiscounted,
            $this->recurrencePrices
        );
    }

    public static function of(): ProductVariantBuilder
    {
        return new self();
    }
}
