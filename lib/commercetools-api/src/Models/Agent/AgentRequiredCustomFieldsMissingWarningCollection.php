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
 * @extends WarningObjectCollection<AgentRequiredCustomFieldsMissingWarning>
 * @method AgentRequiredCustomFieldsMissingWarning current()
 * @method AgentRequiredCustomFieldsMissingWarning end()
 * @method AgentRequiredCustomFieldsMissingWarning at($offset)
 */
class AgentRequiredCustomFieldsMissingWarningCollection extends WarningObjectCollection
{
    /**
     * @psalm-assert AgentRequiredCustomFieldsMissingWarning $value
     * @psalm-param AgentRequiredCustomFieldsMissingWarning|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentRequiredCustomFieldsMissingWarningCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentRequiredCustomFieldsMissingWarning) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentRequiredCustomFieldsMissingWarning
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentRequiredCustomFieldsMissingWarning {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentRequiredCustomFieldsMissingWarning $data */
                $data = AgentRequiredCustomFieldsMissingWarningModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
