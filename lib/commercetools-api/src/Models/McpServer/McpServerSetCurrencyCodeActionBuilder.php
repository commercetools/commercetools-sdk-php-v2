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
 * @implements Builder<McpServerSetCurrencyCodeAction>
 */
final class McpServerSetCurrencyCodeActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $currencyCode;

    /**
     * <p>New currency to set. Must be one of the Project's configured currencies.</p>
     *

     * @return null|string
     */
    public function getCurrencyCode()
    {
        return $this->currencyCode;
    }

    /**
     * @param ?string $currencyCode
     * @return $this
     */
    public function withCurrencyCode(?string $currencyCode)
    {
        $this->currencyCode = $currencyCode;

        return $this;
    }


    public function build(): McpServerSetCurrencyCodeAction
    {
        return new McpServerSetCurrencyCodeActionModel(
            $this->currencyCode
        );
    }

    public static function of(): McpServerSetCurrencyCodeActionBuilder
    {
        return new self();
    }
}
