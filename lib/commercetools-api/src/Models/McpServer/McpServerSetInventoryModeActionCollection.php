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
 * @extends McpServerUpdateActionCollection<McpServerSetInventoryModeAction>
 * @method McpServerSetInventoryModeAction current()
 * @method McpServerSetInventoryModeAction end()
 * @method McpServerSetInventoryModeAction at($offset)
 */
class McpServerSetInventoryModeActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetInventoryModeAction $value
     * @psalm-param McpServerSetInventoryModeAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetInventoryModeActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetInventoryModeAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetInventoryModeAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetInventoryModeAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetInventoryModeAction $data */
                $data = McpServerSetInventoryModeActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
