<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObjectCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends WarningObjectCollection<AgentProductsNotAvailableWarning>
 * @method AgentProductsNotAvailableWarning current()
 * @method AgentProductsNotAvailableWarning end()
 * @method AgentProductsNotAvailableWarning at($offset)
 */
class AgentProductsNotAvailableWarningCollection extends WarningObjectCollection
{
    /**
     * @psalm-assert AgentProductsNotAvailableWarning $value
     * @psalm-param AgentProductsNotAvailableWarning|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentProductsNotAvailableWarningCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentProductsNotAvailableWarning) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentProductsNotAvailableWarning
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentProductsNotAvailableWarning {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentProductsNotAvailableWarning $data */
                $data = AgentProductsNotAvailableWarningModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
