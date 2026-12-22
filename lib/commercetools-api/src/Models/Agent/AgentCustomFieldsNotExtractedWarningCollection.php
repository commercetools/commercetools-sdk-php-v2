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
 * @extends WarningObjectCollection<AgentCustomFieldsNotExtractedWarning>
 * @method AgentCustomFieldsNotExtractedWarning current()
 * @method AgentCustomFieldsNotExtractedWarning end()
 * @method AgentCustomFieldsNotExtractedWarning at($offset)
 */
class AgentCustomFieldsNotExtractedWarningCollection extends WarningObjectCollection
{
    /**
     * @psalm-assert AgentCustomFieldsNotExtractedWarning $value
     * @psalm-param AgentCustomFieldsNotExtractedWarning|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentCustomFieldsNotExtractedWarningCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentCustomFieldsNotExtractedWarning) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentCustomFieldsNotExtractedWarning
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentCustomFieldsNotExtractedWarning {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentCustomFieldsNotExtractedWarning $data */
                $data = AgentCustomFieldsNotExtractedWarningModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
