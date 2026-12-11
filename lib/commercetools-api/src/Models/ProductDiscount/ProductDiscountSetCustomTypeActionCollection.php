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
 * @extends ProductDiscountUpdateActionCollection<ProductDiscountSetCustomTypeAction>
 * @method ProductDiscountSetCustomTypeAction current()
 * @method ProductDiscountSetCustomTypeAction end()
 * @method ProductDiscountSetCustomTypeAction at($offset)
 */
class ProductDiscountSetCustomTypeActionCollection extends ProductDiscountUpdateActionCollection
{
    /**
     * @psalm-assert ProductDiscountSetCustomTypeAction $value
     * @psalm-param ProductDiscountSetCustomTypeAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductDiscountSetCustomTypeActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductDiscountSetCustomTypeAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductDiscountSetCustomTypeAction
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductDiscountSetCustomTypeAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductDiscountSetCustomTypeAction $data */
                $data = ProductDiscountSetCustomTypeActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
