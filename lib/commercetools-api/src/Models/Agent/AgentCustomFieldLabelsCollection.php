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
 * @extends MapperSequence<AgentCustomFieldLabels>
 * @method AgentCustomFieldLabels current()
 * @method AgentCustomFieldLabels end()
 * @method AgentCustomFieldLabels at($offset)
 */
class AgentCustomFieldLabelsCollection extends MapperSequence
{
    /**
     * @psalm-assert AgentCustomFieldLabels $value
     * @psalm-param AgentCustomFieldLabels|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentCustomFieldLabelsCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentCustomFieldLabels) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentCustomFieldLabels
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentCustomFieldLabels {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentCustomFieldLabels $data */
                $data = AgentCustomFieldLabelsModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
