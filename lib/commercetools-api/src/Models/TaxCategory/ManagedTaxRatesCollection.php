<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\MapperSequence;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends MapperSequence<ManagedTaxRates>
 * @method ManagedTaxRates current()
 * @method ManagedTaxRates end()
 * @method ManagedTaxRates at($offset)
 */
class ManagedTaxRatesCollection extends MapperSequence
{
    /**
     * @psalm-assert ManagedTaxRates $value
     * @psalm-param ManagedTaxRates|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ManagedTaxRatesCollection
     */
    public function add($value)
    {
        if (!$value instanceof ManagedTaxRates) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ManagedTaxRates
     */
    protected function mapper()
    {
        return function (?int $index): ?ManagedTaxRates {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ManagedTaxRates $data */
                $data = ManagedTaxRatesModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
