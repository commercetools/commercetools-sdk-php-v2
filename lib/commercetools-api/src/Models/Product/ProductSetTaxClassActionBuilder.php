<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Product;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ProductSetTaxClassAction>
 */
final class ProductSetTaxClassActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxClass;

    /**
     * <p>Key of the tax class to set. If omitted, any existing value is removed.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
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


    public function build(): ProductSetTaxClassAction
    {
        return new ProductSetTaxClassActionModel(
            $this->taxClass
        );
    }

    public static function of(): ProductSetTaxClassActionBuilder
    {
        return new self();
    }
}
