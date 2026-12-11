<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class AgentUnavailableProductModel extends JsonObjectModel implements AgentUnavailableProduct
{
    /**
     *
     * @var ?string
     */
    protected $sku;

    /**
     *
     * @var ?array
     */
    protected $products;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $sku = null,
        ?array $products = null
    ) {
        $this->sku = $sku;
        $this->products = $products;
    }

    /**
     * <p>SKU that is not available in the bound Store.</p>
     *
     *
     * @return null|string
     */
    public function getSku()
    {
        if (is_null($this->sku)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_SKU);
            if (is_null($data)) {
                return null;
            }
            $this->sku = (string) $data;
        }

        return $this->sku;
    }

    /**
     * <p>Requested Products that resolved to the SKU, as they appeared in the input.</p>
     *
     *
     * @return null|array
     */
    public function getProducts()
    {
        if (is_null($this->products)) {
            /** @psalm-var ?list<mixed> $data */
            $data = $this->raw(self::FIELD_PRODUCTS);
            if (is_null($data)) {
                return null;
            }
            $this->products = $data;
        }

        return $this->products;
    }


    /**
     * @param ?string $sku
     */
    public function setSku(?string $sku): void
    {
        $this->sku = $sku;
    }

    /**
     * @param ?array $products
     */
    public function setProducts(?array $products): void
    {
        $this->products = $products;
    }
}
