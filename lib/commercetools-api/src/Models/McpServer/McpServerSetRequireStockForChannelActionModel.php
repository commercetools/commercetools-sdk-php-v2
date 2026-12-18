<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class McpServerSetRequireStockForChannelActionModel extends JsonObjectModel implements McpServerSetRequireStockForChannelAction
{
    public const DISCRIMINATOR_VALUE = 'setRequireStockForChannel';
    /**
     *
     * @var ?string
     */
    protected $action;

    /**
     *
     * @var ?bool
     */
    protected $requireStockForChannel;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?bool $requireStockForChannel = null,
        ?string $action = null
    ) {
        $this->requireStockForChannel = $requireStockForChannel;
        $this->action = $action ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     * <p>Identifies the update action to perform, such as <code>addTool</code>, <code>removeTool</code>, or <code>setTools</code>.</p>
     *
     *
     * @return null|string
     */
    public function getAction()
    {
        if (is_null($this->action)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_ACTION);
            if (is_null($data)) {
                return null;
            }
            $this->action = (string) $data;
        }

        return $this->action;
    }

    /**
     * <p>Whether to require stock. <code>lookup_catalog</code> and <code>get_product</code> are unaffected either way.</p>
     *
     *
     * @return null|bool
     */
    public function getRequireStockForChannel()
    {
        if (is_null($this->requireStockForChannel)) {
            /** @psalm-var ?bool $data */
            $data = $this->raw(self::FIELD_REQUIRE_STOCK_FOR_CHANNEL);
            if (is_null($data)) {
                return null;
            }
            $this->requireStockForChannel = (bool) $data;
        }

        return $this->requireStockForChannel;
    }


    /**
     * @param ?bool $requireStockForChannel
     */
    public function setRequireStockForChannel(?bool $requireStockForChannel): void
    {
        $this->requireStockForChannel = $requireStockForChannel;
    }
}
