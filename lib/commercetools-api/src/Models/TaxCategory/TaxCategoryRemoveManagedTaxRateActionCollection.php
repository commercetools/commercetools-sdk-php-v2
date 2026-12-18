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
 * @extends TaxCategoryUpdateActionCollection<TaxCategoryRemoveManagedTaxRateAction>
 * @method TaxCategoryRemoveManagedTaxRateAction current()
 * @method TaxCategoryRemoveManagedTaxRateAction end()
 * @method TaxCategoryRemoveManagedTaxRateAction at($offset)
 */
class TaxCategoryRemoveManagedTaxRateActionCollection extends TaxCategoryUpdateActionCollection
{
    /**
     * @psalm-assert TaxCategoryRemoveManagedTaxRateAction $value
     * @psalm-param TaxCategoryRemoveManagedTaxRateAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxCategoryRemoveManagedTaxRateActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxCategoryRemoveManagedTaxRateAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxCategoryRemoveManagedTaxRateAction
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxCategoryRemoveManagedTaxRateAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxCategoryRemoveManagedTaxRateAction $data */
                $data = TaxCategoryRemoveManagedTaxRateActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
