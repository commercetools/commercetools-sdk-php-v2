<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Message;

use Commercetools\Api\Models\Message\MessageCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends MessageCollection<StandalonePriceTaxBasisSetMessage>
 * @method StandalonePriceTaxBasisSetMessage current()
 * @method StandalonePriceTaxBasisSetMessage end()
 * @method StandalonePriceTaxBasisSetMessage at($offset)
 */
class StandalonePriceTaxBasisSetMessageCollection extends MessageCollection
{
    /**
     * @psalm-assert StandalonePriceTaxBasisSetMessage $value
     * @psalm-param StandalonePriceTaxBasisSetMessage|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return StandalonePriceTaxBasisSetMessageCollection
     */
    public function add($value)
    {
        if (!$value instanceof StandalonePriceTaxBasisSetMessage) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?StandalonePriceTaxBasisSetMessage
     */
    protected function mapper()
    {
        return function (?int $index): ?StandalonePriceTaxBasisSetMessage {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var StandalonePriceTaxBasisSetMessage $data */
                $data = StandalonePriceTaxBasisSetMessageModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
