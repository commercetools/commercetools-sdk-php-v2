<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Error\ErrorObject;
use Commercetools\Api\Models\Error\ErrorObjectModel;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class AgentProductsNotFoundErrorModel extends JsonObjectModel implements AgentProductsNotFoundError
{
    public const DISCRIMINATOR_VALUE = 'ProductsNotFound';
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
     * @var ?AgentUnresolvedProductCollection
     */
    protected $unresolvedProducts;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $message = null,
        ?AgentUnresolvedProductCollection $unresolvedProducts = null,
        ?string $code = null
    ) {
        $this->message = $message;
        $this->unresolvedProducts = $unresolvedProducts;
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
     * <p>Plain text description of the error.</p>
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
     * <p>Products that Intake could not match or skipped, with their identifiers. Empty if the source list had no lines.</p>
     *
     *
     * @return null|AgentUnresolvedProductCollection
     */
    public function getUnresolvedProducts()
    {
        if (is_null($this->unresolvedProducts)) {
            /** @psalm-var ?list<stdClass> $data */
            $data = $this->raw(self::FIELD_UNRESOLVED_PRODUCTS);
            if (is_null($data)) {
                return null;
            }
            $this->unresolvedProducts = AgentUnresolvedProductCollection::fromArray($data);
        }

        return $this->unresolvedProducts;
    }


    /**
     * @param ?string $message
     */
    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    /**
     * @param ?AgentUnresolvedProductCollection $unresolvedProducts
     */
    public function setUnresolvedProducts(?AgentUnresolvedProductCollection $unresolvedProducts): void
    {
        $this->unresolvedProducts = $unresolvedProducts;
    }

    /**
     * @return mixed
     */
    public function by(string $key)
    {
        $data = $this->raw($key);
        if (is_null($data)) {
            return null;
        }

        return $data;
    }
}
