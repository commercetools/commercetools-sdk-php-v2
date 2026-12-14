<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductDiscount;

use Commercetools\Api\Models\ProductDiscount\ProductDiscountValueCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ProductDiscountValueCollection<ProductDiscountValueFixed>
 * @method ProductDiscountValueFixed current()
 * @method ProductDiscountValueFixed end()
 * @method ProductDiscountValueFixed at($offset)
 */
class ProductDiscountValueFixedCollection extends ProductDiscountValueCollection
{
    /**
     * @psalm-assert ProductDiscountValueFixed $value
     * @psalm-param ProductDiscountValueFixed|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductDiscountValueFixedCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductDiscountValueFixed) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductDiscountValueFixed
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductDiscountValueFixed {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductDiscountValueFixed $data */
                $data = ProductDiscountValueFixedModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
