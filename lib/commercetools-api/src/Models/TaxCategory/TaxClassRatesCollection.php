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
 * @extends MapperSequence<TaxClassRates>
 * @method TaxClassRates current()
 * @method TaxClassRates end()
 * @method TaxClassRates at($offset)
 */
class TaxClassRatesCollection extends MapperSequence
{
    /**
     * @psalm-assert TaxClassRates $value
     * @psalm-param TaxClassRates|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxClassRatesCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxClassRates) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxClassRates
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxClassRates {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxClassRates $data */
                $data = TaxClassRatesModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
