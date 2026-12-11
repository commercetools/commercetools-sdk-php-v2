<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Error\ErrorObject;
use Commercetools\Api\Models\Error\ErrorObjectBuilder;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<AgentProductsNotFoundError>
 */
final class AgentProductsNotFoundErrorBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $message;

    /**

     * @var ?AgentUnresolvedProductCollection
     */
    private $unresolvedProducts;

    /**
     * <p>Plain text description of the error.</p>
     *

     * @return null|string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * <p>Products that Intake could not match or skipped, with their identifiers. Empty if the source list had no lines.</p>
     *

     * @return null|AgentUnresolvedProductCollection
     */
    public function getUnresolvedProducts()
    {
        return $this->unresolvedProducts;
    }

    /**
     * @param ?string $message
     * @return $this
     */
    public function withMessage(?string $message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * @param ?AgentUnresolvedProductCollection $unresolvedProducts
     * @return $this
     */
    public function withUnresolvedProducts(?AgentUnresolvedProductCollection $unresolvedProducts)
    {
        $this->unresolvedProducts = $unresolvedProducts;

        return $this;
    }


    public function build(): AgentProductsNotFoundError
    {
        return new AgentProductsNotFoundErrorModel(
            $this->message,
            $this->unresolvedProducts
        );
    }

    public static function of(): AgentProductsNotFoundErrorBuilder
    {
        return new self();
    }
}
