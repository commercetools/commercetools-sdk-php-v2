<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductDiscount;

use Commercetools\Api\Models\Common\TypedMoneyDraftCollection;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class ProductDiscountValueFixedDraftModel extends JsonObjectModel implements ProductDiscountValueFixedDraft
{
    public const DISCRIMINATOR_VALUE = 'fixed';
    /**
     *
     * @var ?string
     */
    protected $type;

    /**
     *
     * @var ?TypedMoneyDraftCollection
     */
    protected $money;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?TypedMoneyDraftCollection $money = null,
        ?string $type = null
    ) {
        $this->money = $money;
        $this->type = $type ?? self::DISCRIMINATOR_VALUE;
    }

    /**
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
     * <p>Money values provided either in <a href="ctp:api:type:Money">cent precision</a> or <a href="ctp:api:type:HighPrecisionMoneyDraft">high precision</a> for different currencies.</p>
     * <p>A Price is matched only if this array contains a value with the same currency. The Product Discount is applied only if that value is lower than the Price's value. For example, if the array contains 10€ and 15$, a matching 25€ Price is discounted to 10€, but a matching 12$ Price is not discounted by this Product Discount.</p>
     * <p>If the Product Discount is not applied, the next matching Product Discount according to the <code>sortOrder</code> applies, if any.</p>
     * <p>A value of <code>0</code> sets the discounted price to <code>0</code>.</p>
     * <p>If the array is empty, contains a negative value, or contains multiple values of the same currency, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *
     *
     * @return null|TypedMoneyDraftCollection
     */
    public function getMoney()
    {
        if (is_null($this->money)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_MONEY);
            if (is_null($data)) {
                return null;
            }
            $this->money = TypedMoneyDraftCollection::fromArray($data);
        }

        return $this->money;
    }


    /**
     * @param ?TypedMoneyDraftCollection $money
     */
    public function setMoney(?TypedMoneyDraftCollection $money): void
    {
        $this->money = $money;
    }
}
