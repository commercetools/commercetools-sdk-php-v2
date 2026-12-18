<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<McpServerSetInventoryModeAction>
 */
final class McpServerSetInventoryModeActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $inventoryMode;

    /**
     * <p>New inventory mode to set. <code>ReserveOnCart</code> is not supported for Shopper MCP and is rejected.</p>
     *

     * @return null|string
     */
    public function getInventoryMode()
    {
        return $this->inventoryMode;
    }

    /**
     * @param ?string $inventoryMode
     * @return $this
     */
    public function withInventoryMode(?string $inventoryMode)
    {
        $this->inventoryMode = $inventoryMode;

        return $this;
    }


    public function build(): McpServerSetInventoryModeAction
    {
        return new McpServerSetInventoryModeActionModel(
            $this->inventoryMode
        );
    }

    public static function of(): McpServerSetInventoryModeActionBuilder
    {
        return new self();
    }
}
