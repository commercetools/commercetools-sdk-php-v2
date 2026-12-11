<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductDiscount;

use Commercetools\Api\Models\ProductDiscount\ProductDiscountUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ProductDiscountUpdateActionCollection<ProductDiscountSetCustomFieldAction>
 * @method ProductDiscountSetCustomFieldAction current()
 * @method ProductDiscountSetCustomFieldAction end()
 * @method ProductDiscountSetCustomFieldAction at($offset)
 */
class ProductDiscountSetCustomFieldActionCollection extends ProductDiscountUpdateActionCollection
{
    /**
     * @psalm-assert ProductDiscountSetCustomFieldAction $value
     * @psalm-param ProductDiscountSetCustomFieldAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductDiscountSetCustomFieldActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductDiscountSetCustomFieldAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductDiscountSetCustomFieldAction
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductDiscountSetCustomFieldAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductDiscountSetCustomFieldAction $data */
                $data = ProductDiscountSetCustomFieldActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
