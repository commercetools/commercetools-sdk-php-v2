<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\McpServer\McpServerConfigDraftCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends McpServerConfigDraftCollection<UCPShopperMcpServerConfigDraft>
 * @method UCPShopperMcpServerConfigDraft current()
 * @method UCPShopperMcpServerConfigDraft end()
 * @method UCPShopperMcpServerConfigDraft at($offset)
 */
class UCPShopperMcpServerConfigDraftCollection extends McpServerConfigDraftCollection
{
    /**
     * @psalm-assert UCPShopperMcpServerConfigDraft $value
     * @psalm-param UCPShopperMcpServerConfigDraft|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return UCPShopperMcpServerConfigDraftCollection
     */
    public function add($value)
    {
        if (!$value instanceof UCPShopperMcpServerConfigDraft) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?UCPShopperMcpServerConfigDraft
     */
    protected function mapper()
    {
        return function (?int $index): ?UCPShopperMcpServerConfigDraft {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var UCPShopperMcpServerConfigDraft $data */
                $data = UCPShopperMcpServerConfigDraftModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
