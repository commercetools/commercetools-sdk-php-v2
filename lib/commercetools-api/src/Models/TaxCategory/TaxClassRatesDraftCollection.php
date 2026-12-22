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
 * @extends MapperSequence<TaxClassRatesDraft>
 * @method TaxClassRatesDraft current()
 * @method TaxClassRatesDraft end()
 * @method TaxClassRatesDraft at($offset)
 */
class TaxClassRatesDraftCollection extends MapperSequence
{
    /**
     * @psalm-assert TaxClassRatesDraft $value
     * @psalm-param TaxClassRatesDraft|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return TaxClassRatesDraftCollection
     */
    public function add($value)
    {
        if (!$value instanceof TaxClassRatesDraft) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?TaxClassRatesDraft
     */
    protected function mapper()
    {
        return function (?int $index): ?TaxClassRatesDraft {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var TaxClassRatesDraft $data */
                $data = TaxClassRatesDraftModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
