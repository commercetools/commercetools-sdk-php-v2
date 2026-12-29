<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Api\Models\TaxCategory\TaxCategoryUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends TaxCategoryUpdateActionCollection<TaxCategoryAddTaxClassAction>
 * @method TaxCategoryAddTaxClassAction current()
 * @method TaxCategoryAddTaxClassAction end()
 * @method TaxCategoryAddTaxClassAction at($offset)
 */
class TaxCategoryAddTaxClassActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategoryAddTaxClassAction $value
     * @psalm-param TaxCategoryAddTaxClassAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategoryAddTaxClassActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategoryAddTaxClassAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategoryAddTaxClassAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategoryAddTaxClassAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategoryAddTaxClassAction $data */
                $data = TaxCategoryAddTaxClassActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
