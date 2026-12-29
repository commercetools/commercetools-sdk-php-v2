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
 * @extends TaxCategoryUpdateActionCollection<TaxCategorySetTaxClassRateAction>
 * @method TaxCategorySetTaxClassRateAction current()
 * @method TaxCategorySetTaxClassRateAction end()
 * @method TaxCategorySetTaxClassRateAction at($offset)
 */
class TaxCategorySetTaxClassRateActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategorySetTaxClassRateAction $value
     * @psalm-param TaxCategorySetTaxClassRateAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategorySetTaxClassRateActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategorySetTaxClassRateAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategorySetTaxClassRateAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategorySetTaxClassRateAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategorySetTaxClassRateAction $data */
                $data = TaxCategorySetTaxClassRateActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
