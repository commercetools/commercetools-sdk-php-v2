<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\Store\StoreKeyReference;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface McpServerSetStoreAction extends McpServerUpdateAction
{
    public const FIELD_STORE = 'store';

    /**
     * <p>New Store to set. Must reference an existing Store in the Project.</p>
     *

     * @return null|StoreKeyReference
     */
    public function getStore();

    /**
     * @param ?StoreKeyReference $store
     */
    public function setStore(?StoreKeyReference $store): void;
}
