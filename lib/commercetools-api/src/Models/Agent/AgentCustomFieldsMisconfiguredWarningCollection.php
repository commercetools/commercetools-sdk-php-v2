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
 * @extends WarningObjectCollection<AgentCustomFieldsMisconfiguredWarning>
 * @method AgentCustomFieldsMisconfiguredWarning current()
 * @method AgentCustomFieldsMisconfiguredWarning end()
 * @method AgentCustomFieldsMisconfiguredWarning at($offset)
 */
class AgentCustomFieldsMisconfiguredWarningCollection extends WarningObjectCollection
{
    /**
     * @psalm-assert AgentCustomFieldsMisconfiguredWarning $value
     * @psalm-param AgentCustomFieldsMisconfiguredWarning|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentCustomFieldsMisconfiguredWarningCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentCustomFieldsMisconfiguredWarning) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentCustomFieldsMisconfiguredWarning
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentCustomFieldsMisconfiguredWarning {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentCustomFieldsMisconfiguredWarning $data */
                $data = AgentCustomFieldsMisconfiguredWarningModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
