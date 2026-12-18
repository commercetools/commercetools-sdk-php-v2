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
 * @extends McpServerUpdateActionCollection<McpServerSetLocaleAction>
 * @method McpServerSetLocaleAction current()
 * @method McpServerSetLocaleAction end()
 * @method McpServerSetLocaleAction at($offset)
 */
class McpServerSetLocaleActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetLocaleAction $value
     * @psalm-param McpServerSetLocaleAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetLocaleActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetLocaleAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetLocaleAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetLocaleAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetLocaleAction $data */
                $data = McpServerSetLocaleActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
