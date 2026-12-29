<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Product;

use Commercetools\Api\Models\Product\ProductUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ProductUpdateActionCollection<ProductSetTaxClassAction>
 * @method ProductSetTaxClassAction current()
 * @method ProductSetTaxClassAction end()
 * @method ProductSetTaxClassAction at($offset)
 */
class ProductSetTaxClassActionCollection extends ProductUpdateActionCollection
{
    /**
     * @psalm-assert ProductSetTaxClassAction $value
     * @psalm-param ProductSetTaxClassAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductSetTaxClassActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductSetTaxClassAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductSetTaxClassAction
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductSetTaxClassAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductSetTaxClassAction $data */
                $data = ProductSetTaxClassActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
