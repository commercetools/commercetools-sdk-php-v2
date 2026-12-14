<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductDiscount;

use Commercetools\Api\Models\Common\TypedMoneyCollection;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ProductDiscountValueFixed>
 */
final class ProductDiscountValueFixedBuilder implements Builder
{
    /**

     * @var ?TypedMoneyCollection
     */
    private $money;

    /**
     * <p>Money values in <a href="ctp:api:type:CentPrecisionMoney">cent precision</a> or <a href="ctp:api:type:HighPrecisionMoney">high precision</a> of different currencies.</p>
     * <p>A Price is matched only if this array contains a value with the same currency.</p>
     * <p>The Product Discount is applied only if the value is lower than the Price's value. If the discount is not applied, the next matching Product Discount according to the <code>sortOrder</code> applies, if any.</p>
     *

     * @return null|TypedMoneyCollection
     */
    public function getMoney()
    {
        return $this->money;
    }

    /**
     * @param ?TypedMoneyCollection $money
     * @return $this
     */
    public function withMoney(?TypedMoneyCollection $money)
    {
        $this->money = $money;

        return $this;
    }


    public function build(): ProductDiscountValueFixed
    {
        return new ProductDiscountValueFixedModel(
            $this->money
        );
    }

    public static function of(): ProductDiscountValueFixedBuilder
    {
        return new self();
    }
}
