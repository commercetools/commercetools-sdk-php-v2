<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface McpServerSetCurrencyCodeAction extends McpServerUpdateAction
{
    public const FIELD_CURRENCY_CODE = 'currencyCode';

    /**
     * <p>New currency to set. Must be one of the Project's configured currencies.</p>
     *

     * @return null|string
     */
    public function getCurrencyCode();

    /**
     * @param ?string $currencyCode
     */
    public function setCurrencyCode(?string $currencyCode): void;
}
