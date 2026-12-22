<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\StandalonePrice;

use Commercetools\Api\Models\StandalonePrice\StandalonePriceUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends StandalonePriceUpdateActionCollection<StandalonePriceSetTaxBasisAction>
 * @method StandalonePriceSetTaxBasisAction current()
 * @method StandalonePriceSetTaxBasisAction end()
 * @method StandalonePriceSetTaxBasisAction at($offset)
 */
class StandalonePriceSetTaxBasisActionCollection extends StandalonePriceUpdateActionCollection
{
    /**
     * @psalm-assert StandalonePriceSetTaxBasisAction $value
     * @psalm-param StandalonePriceSetTaxBasisAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return StandalonePriceSetTaxBasisActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof StandalonePriceSetTaxBasisAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?StandalonePriceSetTaxBasisAction
     */
    protected function mapper()
    {
        return function (?int $index): ?StandalonePriceSetTaxBasisAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var StandalonePriceSetTaxBasisAction $data */
                $data = StandalonePriceSetTaxBasisActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
