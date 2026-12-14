<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\MapperSequence;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends MapperSequence<AgentUnavailableProduct>
 * @method AgentUnavailableProduct current()
 * @method AgentUnavailableProduct end()
 * @method AgentUnavailableProduct at($offset)
 */
class AgentUnavailableProductCollection extends MapperSequence
{
    /**
     * @psalm-assert AgentUnavailableProduct $value
     * @psalm-param AgentUnavailableProduct|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentUnavailableProductCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentUnavailableProduct) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentUnavailableProduct
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentUnavailableProduct {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentUnavailableProduct $data */
                $data = AgentUnavailableProductModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
