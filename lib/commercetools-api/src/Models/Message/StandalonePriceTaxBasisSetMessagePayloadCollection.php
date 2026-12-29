<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Message;

use Commercetools\Api\Models\Message\MessagePayloadCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends MessagePayloadCollection<StandalonePriceTaxBasisSetMessagePayload>
 * @method StandalonePriceTaxBasisSetMessagePayload current()
 * @method StandalonePriceTaxBasisSetMessagePayload end()
 * @method StandalonePriceTaxBasisSetMessagePayload at($offset)
 */
class StandalonePriceTaxBasisSetMessagePayloadCollection extends MessagePayloadCollection
{
    /**
     * @psalm-assert StandalonePriceTaxBasisSetMessagePayload $value
     * @psalm-param StandalonePriceTaxBasisSetMessagePayload|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return StandalonePriceTaxBasisSetMessagePayloadCollection
     */
    public function add($value)
    {
        if (!$value instanceof StandalonePriceTaxBasisSetMessagePayload) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?StandalonePriceTaxBasisSetMessagePayload
     */
    protected function mapper()
    {
        return function (?int $index): ?StandalonePriceTaxBasisSetMessagePayload {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var StandalonePriceTaxBasisSetMessagePayload $data */
                $data = StandalonePriceTaxBasisSetMessagePayloadModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
