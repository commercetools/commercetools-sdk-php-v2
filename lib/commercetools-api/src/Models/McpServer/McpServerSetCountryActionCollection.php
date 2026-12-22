<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\McpServer\McpServerUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends McpServerUpdateActionCollection<McpServerSetCountryAction>
 * @method McpServerSetCountryAction current()
 * @method McpServerSetCountryAction end()
 * @method McpServerSetCountryAction at($offset)
 */
class McpServerSetCountryActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetCountryAction $value
     * @psalm-param McpServerSetCountryAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetCountryActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetCountryAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetCountryAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetCountryAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetCountryAction $data */
                $data = McpServerSetCountryActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
