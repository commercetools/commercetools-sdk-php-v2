<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Variant;

use Commercetools\Api\Models\Variant\VariantUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends VariantUpdateActionCollection<VariantSetTaxClassAction>
 * @method VariantSetTaxClassAction current()
 * @method VariantSetTaxClassAction end()
 * @method VariantSetTaxClassAction at($offset)
 */
class VariantSetTaxClassActionCollection extends VariantUpdateActionCollection
{
    /**
     * @psalm-assert VariantSetTaxClassAction $value
     * @psalm-param VariantSetTaxClassAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return VariantSetTaxClassActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof VariantSetTaxClassAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?VariantSetTaxClassAction
     */
    protected function mapper()
    {
        return function (?int $index): ?VariantSetTaxClassAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var VariantSetTaxClassAction $data */
                $data = VariantSetTaxClassActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
