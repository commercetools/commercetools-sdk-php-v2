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
 * @extends MapperSequence<TaxClassRate>
 * @method TaxClassRate current()
 * @method TaxClassRate end()
 * @method TaxClassRate at($offset)
 */
class TaxClassRateCollection extends MapperSequence
{
    /**
     * @psalm-assert TaxClassRate $value
     * @psalm-param TaxClassRate|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxClassRateCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxClassRate) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxClassRate
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxClassRate {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxClassRate $data */
                $data = TaxClassRateModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
