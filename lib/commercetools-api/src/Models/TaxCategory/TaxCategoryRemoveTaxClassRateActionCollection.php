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
 * @extends TaxCategoryUpdateActionCollection<TaxCategoryRemoveTaxClassRateAction>
 * @method TaxCategoryRemoveTaxClassRateAction current()
 * @method TaxCategoryRemoveTaxClassRateAction end()
 * @method TaxCategoryRemoveTaxClassRateAction at($offset)
 */
class TaxCategoryRemoveTaxClassRateActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategoryRemoveTaxClassRateAction $value
     * @psalm-param TaxCategoryRemoveTaxClassRateAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategoryRemoveTaxClassRateActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategoryRemoveTaxClassRateAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategoryRemoveTaxClassRateAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategoryRemoveTaxClassRateAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategoryRemoveTaxClassRateAction $data */
                $data = TaxCategoryRemoveTaxClassRateActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
