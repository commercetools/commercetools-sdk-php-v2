<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductDiscount;

use Commercetools\Api\Models\ProductDiscount\ProductDiscountValueDraftCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ProductDiscountValueDraftCollection<ProductDiscountValueFixedDraft>
 * @method ProductDiscountValueFixedDraft current()
 * @method ProductDiscountValueFixedDraft end()
 * @method ProductDiscountValueFixedDraft at($offset)
 */
class ProductDiscountValueFixedDraftCollection extends ProductDiscountValueDraftCollection
{
    /**
     * @psalm-assert ProductDiscountValueFixedDraft $value
     * @psalm-param ProductDiscountValueFixedDraft|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductDiscountValueFixedDraftCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductDiscountValueFixedDraft) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductDiscountValueFixedDraft
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductDiscountValueFixedDraft {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductDiscountValueFixedDraft $data */
                $data = ProductDiscountValueFixedDraftModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
