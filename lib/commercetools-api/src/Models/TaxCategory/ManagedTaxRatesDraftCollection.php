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
 * @extends MapperSequence<ManagedTaxRatesDraft>
 * @method ManagedTaxRatesDraft current()
 * @method ManagedTaxRatesDraft end()
 * @method ManagedTaxRatesDraft at($offset)
 */
class ManagedTaxRatesDraftCollection extends MapperSequence
{
    /**
     * @psalm-assert ManagedTaxRatesDraft $value
     * @psalm-param ManagedTaxRatesDraft|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ManagedTaxRatesDraftCollection
     */
    public function add($value)
    {
        if (!$value instanceof ManagedTaxRatesDraft) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ManagedTaxRatesDraft
     */
    protected function mapper()
    {
        return function (?int $index): ?ManagedTaxRatesDraft {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ManagedTaxRatesDraft $data */
                $data = ManagedTaxRatesDraftModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
