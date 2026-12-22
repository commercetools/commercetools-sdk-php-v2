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
 * @implements Builder<McpServerSetRequireStockForChannelAction>
 */
final class McpServerSetRequireStockForChannelActionBuilder implements Builder
{
    /**

     * @var ?bool
     */
    private $requireStockForChannel;

    /**
     * <p>Whether to require stock. <code>lookup_catalog</code> and <code>get_product</code> are unaffected either way.</p>
     *

     * @return null|bool
     */
    public function getRequireStockForChannel()
    {
        return $this->requireStockForChannel;
    }

    /**
     * @param ?bool $requireStockForChannel
     * @return $this
     */
    public function withRequireStockForChannel(?bool $requireStockForChannel)
    {
        $this->requireStockForChannel = $requireStockForChannel;

        return $this;
    }


    public function build(): McpServerSetRequireStockForChannelAction
    {
        return new McpServerSetRequireStockForChannelActionModel(
            $this->requireStockForChannel
        );
    }

    public static function of(): McpServerSetRequireStockForChannelActionBuilder
    {
        return new self();
    }
}
