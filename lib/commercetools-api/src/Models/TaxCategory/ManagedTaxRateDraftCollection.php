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
 * @extends MapperSequence<ManagedTaxRateDraft>
 * @method ManagedTaxRateDraft current()
 * @method ManagedTaxRateDraft end()
 * @method ManagedTaxRateDraft at($offset)
 */
class ManagedTaxRateDraftCollection extends MapperSequence
{
    /**
     * @psalm-assert ManagedTaxRateDraft $value
     * @psalm-param ManagedTaxRateDraft|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ManagedTaxRateDraftCollection
     */
    public function add($value)
    {
        if (!$value instanceof ManagedTaxRateDraft) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ManagedTaxRateDraft
     */
    protected function mapper()
    {
        return function (?int $index): ?ManagedTaxRateDraft {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ManagedTaxRateDraft $data */
                $data = ManagedTaxRateDraftModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
