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
 * @extends TaxCategoryUpdateActionCollection<TaxCategoryRemoveTaxClassAction>
 * @method TaxCategoryRemoveTaxClassAction current()
 * @method TaxCategoryRemoveTaxClassAction end()
 * @method TaxCategoryRemoveTaxClassAction at($offset)
 */
class TaxCategoryRemoveTaxClassActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategoryRemoveTaxClassAction $value
     * @psalm-param TaxCategoryRemoveTaxClassAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategoryRemoveTaxClassActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategoryRemoveTaxClassAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategoryRemoveTaxClassAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategoryRemoveTaxClassAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategoryRemoveTaxClassAction $data */
                $data = TaxCategoryRemoveTaxClassActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
