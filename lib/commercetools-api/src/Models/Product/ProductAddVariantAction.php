<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Product;

use Commercetools\Api\Models\Common\AssetDraftCollection;
use Commercetools\Api\Models\Common\ImageCollection;
use Commercetools\Api\Models\Common\PriceDraftCollection;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface ProductAddVariantAction extends ProductUpdateAction
{
    public const FIELD_SKU = 'sku';
    public const FIELD_KEY = 'key';
    public const FIELD_PRICES = 'prices';
    public const FIELD_IMAGES = 'images';
    public const FIELD_ATTRIBUTES = 'attributes';
    public const FIELD_TAX_CLASS = 'taxClass';
    public const FIELD_STAGED = 'staged';
    public const FIELD_ASSETS = 'assets';

    /**
     * <p>Value to set. Must be unique across all ProductVariants in a Project.</p>
     *

     * @return null|string
     */
    public function getSku();

    /**
     * <p>Value to set. Must be unique among ProductVariants in the same Product.</p>
     *

     * @return null|string
     */
    public function getKey();

    /**
     * <p>Embedded Prices for the Product Variant.</p>
     *

     * @return null|PriceDraftCollection
     */
    public function getPrices();

    /**
     * <p>Images for the Product Variant.</p>
     *

     * @return null|ImageCollection
     */
    public function getImages();

    /**
     * <p>Attributes for the Product Variant.</p>
     *

     * @return null|AttributeCollection
     */
    public function getAttributes();

    /**
     * <p>Key of the tax class of the Product Variant, as defined in the <code>classRates</code> of the <code>taxCategory</code> of the Product. Overrides the <code>taxClass</code> of the Product.</p>
     * <p>If the <code>taxCategory</code> of the Product doesn't define the tax class in its <code>classRates</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * <p>Whether the new Product Variant is only staged. If <code>false</code> the new Product Variant is both current and staged.</p>
     *

     * @return null|bool
     */
    public function getStaged();

    /**
     * <p>Media assets for the Product Variant.</p>
     *

     * @return null|AssetDraftCollection
     */
    public function getAssets();

    /**
     * @param ?string $sku
     */
    public function setSku(?string $sku): void;

    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void;

    /**
     * @param ?PriceDraftCollection $prices
     */
    public function setPrices(?PriceDraftCollection $prices): void;

    /**
     * @param ?ImageCollection $images
     */
    public function setImages(?ImageCollection $images): void;

    /**
     * @param ?AttributeCollection $attributes
     */
    public function setAttributes(?AttributeCollection $attributes): void;

    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void;

    /**
     * @param ?bool $staged
     */
    public function setStaged(?bool $staged): void;

    /**
     * @param ?AssetDraftCollection $assets
     */
    public function setAssets(?AssetDraftCollection $assets): void;
}
