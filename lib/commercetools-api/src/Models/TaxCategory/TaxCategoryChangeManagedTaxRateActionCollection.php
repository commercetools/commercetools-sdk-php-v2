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
 * @extends TaxCategoryUpdateActionCollection<TaxCategoryChangeManagedTaxRateAction>
 * @method TaxCategoryChangeManagedTaxRateAction current()
 * @method TaxCategoryChangeManagedTaxRateAction end()
 * @method TaxCategoryChangeManagedTaxRateAction at($offset)
 */
class TaxCategoryChangeManagedTaxRateActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategoryChangeManagedTaxRateAction $value
     * @psalm-param TaxCategoryChangeManagedTaxRateAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategoryChangeManagedTaxRateActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategoryChangeManagedTaxRateAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategoryChangeManagedTaxRateAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategoryChangeManagedTaxRateAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategoryChangeManagedTaxRateAction $data */
                $data = TaxCategoryChangeManagedTaxRateActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
