<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductDiscount;

use Commercetools\Api\Models\Common\TypedMoneyDraftCollection;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<ProductDiscountValueFixedDraft>
 */
final class ProductDiscountValueFixedDraftBuilder implements Builder
{
    /**

     * @var ?TypedMoneyDraftCollection
     */
    private $money;

    /**
     * <p>Money values provided either in <a href="ctp:api:type:Money">cent precision</a> or <a href="ctp:api:type:HighPrecisionMoneyDraft">high precision</a> for different currencies.</p>
     * <p>A Price is matched only if this array contains a value with the same currency. The Product Discount is applied only if that value is lower than the Price's value. For example, if the array contains 10€ and 15$, a matching 25€ Price is discounted to 10€, but a matching 12$ Price is not discounted by this Product Discount.</p>
     * <p>If the Product Discount is not applied, the next matching Product Discount according to the <code>sortOrder</code> applies, if any.</p>
     * <p>A value of <code>0</code> sets the discounted price to <code>0</code>.</p>
     * <p>If the array is empty, contains a negative value, or contains multiple values of the same currency, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|TypedMoneyDraftCollection
     */
    public function getMoney()
    {
        return $this->money;
    }

    /**
     * @param ?TypedMoneyDraftCollection $money
     * @return $this
     */
    public function withMoney(?TypedMoneyDraftCollection $money)
    {
        $this->money = $money;

        return $this;
    }


    public function build(): ProductDiscountValueFixedDraft
    {
        return new ProductDiscountValueFixedDraftModel(
            $this->money
        );
    }

    public static function of(): ProductDiscountValueFixedDraftBuilder
    {
        return new self();
    }
}
