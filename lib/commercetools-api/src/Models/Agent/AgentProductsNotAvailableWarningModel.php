<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObject;
use Commercetools\Api\Models\Warning\WarningObjectModel;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class AgentProductsNotAvailableWarningModel extends JsonObjectModel implements AgentProductsNotAvailableWarning
{
    public const DISCRIMINATOR_VALUE = 'ProductsNotAvailable';
    /**
     *
     * @var ?string
     */
    protected $code;

    /**
     *
     * @var ?string
     */
    protected $message;

    /**
     *
     * @var ?AgentUnavailableProductCollection
     */
    protected $unavailableProducts;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $message = null,
        ?AgentUnavailableProductCollection $unavailableProducts = null,
        ?string $code = null
    ) {
        $this->message = $message;
        $this->unavailableProducts = $unavailableProducts;
        $this->code = $code ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getCode()
    {
        if (is_null($this->code)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_CODE);
            if (is_null($data)) {
                return null;
            }
            $this->code = (string) $data;
        }

        return $this->code;
    }

    /**
     * <p>Plain text description of the omitted Products.</p>
     *
     *
     * @return null|string
     */
    public function getMessage()
    {
        if (is_null($this->message)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_MESSAGE);
            if (is_null($data)) {
                return null;
            }
            $this->message = (string) $data;
        }

        return $this->message;
    }

    /**
     * <p>SKUs that are not available in the bound Store, with the requested Products that resolved to each SKU.</p>
     *
     *
     * @return null|AgentUnavailableProductCollection
     */
    public function getUnavailableProducts()
    {
        if (is_null($this->unavailableProducts)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_UNAVAILABLE_PRODUCTS);
            if (is_null($data)) {
                return null;
            }
            $this->unavailableProducts = AgentUnavailableProductCollection::fromArray($data);
        }

        return $this->unavailableProducts;
    }


    /**
     * @param ?string $message
     */
    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    /**
     * @param ?AgentUnavailableProductCollection $unavailableProducts
     */
    public function setUnavailableProducts(?AgentUnavailableProductCollection $unavailableProducts): void
    {
        $this->unavailableProducts = $unavailableProducts;
    }
}
