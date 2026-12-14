<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface AgentUnavailableProduct extends JsonObject
{
    public const FIELD_SKU = 'sku';
    public const FIELD_PRODUCTS = 'products';

    /**
     * <p>SKU that is not available in the bound Store.</p>
     *

     * @return null|string
     */
    public function getSku();

    /**
     * <p>Requested Products that resolved to the SKU, as they appeared in the input.</p>
     *

     * @return null|array
     */
    public function getProducts();

    /**
     * @param ?string $sku
     */
    public function setSku(?string $sku): void;

    /**
     * @param ?array $products
     */
    public function setProducts(?array $products): void;
}
