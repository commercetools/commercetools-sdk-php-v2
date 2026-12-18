<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface McpServerSetRequireStockForChannelAction extends McpServerUpdateAction
{
    public const FIELD_REQUIRE_STOCK_FOR_CHANNEL = 'requireStockForChannel';

    /**
     * <p>Whether to require stock. <code>lookup_catalog</code> and <code>get_product</code> are unaffected either way.</p>
     *

     * @return null|bool
     */
    public function getRequireStockForChannel();

    /**
     * @param ?bool $requireStockForChannel
     */
    public function setRequireStockForChannel(?bool $requireStockForChannel): void;
}
