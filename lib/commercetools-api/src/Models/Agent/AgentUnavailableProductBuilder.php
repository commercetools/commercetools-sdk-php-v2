<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<AgentUnavailableProduct>
 */
final class AgentUnavailableProductBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $sku;

    /**

     * @var ?array
     */
    private $products;

    /**
     * <p>SKU that is not available in the bound Store.</p>
     *

     * @return null|string
     */
    public function getSku()
    {
        return $this->sku;
    }

    /**
     * <p>Requested Products that resolved to the SKU, as they appeared in the input.</p>
     *

     * @return null|array
     */
    public function getProducts()
    {
        return $this->products;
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
     * @param ?array $products
     * @return $this
     */
    public function withProducts(?array $products)
    {
        $this->products = $products;

        return $this;
    }


    public function build(): AgentUnavailableProduct
    {
        return new AgentUnavailableProductModel(
            $this->sku,
            $this->products
        );
    }

    public static function of(): AgentUnavailableProductBuilder
    {
        return new self();
    }
}
