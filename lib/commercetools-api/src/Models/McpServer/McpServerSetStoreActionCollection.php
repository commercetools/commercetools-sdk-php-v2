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
 * @extends McpServerUpdateActionCollection<McpServerSetStoreAction>
 * @method McpServerSetStoreAction current()
 * @method McpServerSetStoreAction end()
 * @method McpServerSetStoreAction at($offset)
 */
class McpServerSetStoreActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetStoreAction $value
     * @psalm-param McpServerSetStoreAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetStoreActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetStoreAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetStoreAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetStoreAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetStoreAction $data */
                $data = McpServerSetStoreActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
