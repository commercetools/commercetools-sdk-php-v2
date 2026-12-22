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
 * @extends McpServerUpdateActionCollection<McpServerSetSupplyChannelAction>
 * @method McpServerSetSupplyChannelAction current()
 * @method McpServerSetSupplyChannelAction end()
 * @method McpServerSetSupplyChannelAction at($offset)
 */
class McpServerSetSupplyChannelActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetSupplyChannelAction $value
     * @psalm-param McpServerSetSupplyChannelAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetSupplyChannelActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetSupplyChannelAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetSupplyChannelAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetSupplyChannelAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetSupplyChannelAction $data */
                $data = McpServerSetSupplyChannelActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
