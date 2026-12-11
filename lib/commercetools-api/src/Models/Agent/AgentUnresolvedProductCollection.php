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
 * @extends MapperSequence<AgentUnresolvedProduct>
 * @method AgentUnresolvedProduct current()
 * @method AgentUnresolvedProduct end()
 * @method AgentUnresolvedProduct at($offset)
 */
class AgentUnresolvedProductCollection extends MapperSequence
{
    /**
     * @psalm-assert AgentUnresolvedProduct $value
     * @psalm-param AgentUnresolvedProduct|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentUnresolvedProductCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentUnresolvedProduct) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentUnresolvedProduct
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentUnresolvedProduct {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentUnresolvedProduct $data */
                $data = AgentUnresolvedProductModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
