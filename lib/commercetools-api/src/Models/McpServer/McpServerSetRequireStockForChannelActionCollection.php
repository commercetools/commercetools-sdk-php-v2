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
 * @extends McpServerUpdateActionCollection<McpServerSetRequireStockForChannelAction>
 * @method McpServerSetRequireStockForChannelAction current()
 * @method McpServerSetRequireStockForChannelAction end()
 * @method McpServerSetRequireStockForChannelAction at($offset)
 */
class McpServerSetRequireStockForChannelActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetRequireStockForChannelAction $value
     * @psalm-param McpServerSetRequireStockForChannelAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetRequireStockForChannelActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetRequireStockForChannelAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetRequireStockForChannelAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetRequireStockForChannelAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetRequireStockForChannelAction $data */
                $data = McpServerSetRequireStockForChannelActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
