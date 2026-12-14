<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Error\ErrorObjectCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ErrorObjectCollection<AgentProductsNotAvailableError>
 * @method AgentProductsNotAvailableError current()
 * @method AgentProductsNotAvailableError end()
 * @method AgentProductsNotAvailableError at($offset)
 */
class AgentProductsNotAvailableErrorCollection extends ErrorObjectCollection
{
    /**
     * @psalm-assert AgentProductsNotAvailableError $value
     * @psalm-param AgentProductsNotAvailableError|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return AgentProductsNotAvailableErrorCollection
     */
    public function add($value)
    {
        if (!$value instanceof AgentProductsNotAvailableError) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?AgentProductsNotAvailableError
     */
    protected function mapper()
    {
        return function (?int $index): ?AgentProductsNotAvailableError {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var AgentProductsNotAvailableError $data */
                $data = AgentProductsNotAvailableErrorModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
