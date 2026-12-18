<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\McpServer\McpServerConfigCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends McpServerConfigCollection<UCPShopperMcpServerConfig>
 * @method UCPShopperMcpServerConfig current()
 * @method UCPShopperMcpServerConfig end()
 * @method UCPShopperMcpServerConfig at($offset)
 */
class UCPShopperMcpServerConfigCollection extends McpServerConfigCollection
{
    /**
     * @psalm-assert UCPShopperMcpServerConfig $value
     * @psalm-param UCPShopperMcpServerConfig|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return UCPShopperMcpServerConfigCollection
     */
    public function add($value)
    {
        if (!$value instanceof UCPShopperMcpServerConfig) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?UCPShopperMcpServerConfig
     */
    protected function mapper()
    {
        return function (?int $index): ?UCPShopperMcpServerConfig {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var UCPShopperMcpServerConfig $data */
                $data = UCPShopperMcpServerConfigModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
