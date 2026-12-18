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
 * @extends ProductUpdateActionCollection<ProductSetProductVariantTaxClassAction>
 * @method ProductSetProductVariantTaxClassAction current()
 * @method ProductSetProductVariantTaxClassAction end()
 * @method ProductSetProductVariantTaxClassAction at($offset)
 */
class ProductSetProductVariantTaxClassActionCollection extends ProductUpdateActionCollection
{
    /**
     * @psalm-assert ProductSetProductVariantTaxClassAction $value
     * @psalm-param ProductSetProductVariantTaxClassAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductSetProductVariantTaxClassActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductSetProductVariantTaxClassAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductSetProductVariantTaxClassAction
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductSetProductVariantTaxClassAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductSetProductVariantTaxClassAction $data */
                $data = ProductSetProductVariantTaxClassActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
