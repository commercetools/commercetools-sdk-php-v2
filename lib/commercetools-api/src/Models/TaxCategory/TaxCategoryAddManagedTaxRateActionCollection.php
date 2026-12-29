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
 * @extends TaxCategoryUpdateActionCollection<TaxCategoryAddManagedTaxRateAction>
 * @method TaxCategoryAddManagedTaxRateAction current()
 * @method TaxCategoryAddManagedTaxRateAction end()
 * @method TaxCategoryAddManagedTaxRateAction at($offset)
 */
class TaxCategoryAddManagedTaxRateActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategoryAddManagedTaxRateAction $value
     * @psalm-param TaxCategoryAddManagedTaxRateAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategoryAddManagedTaxRateActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategoryAddManagedTaxRateAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategoryAddManagedTaxRateAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategoryAddManagedTaxRateAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategoryAddManagedTaxRateAction $data */
                $data = TaxCategoryAddManagedTaxRateActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
