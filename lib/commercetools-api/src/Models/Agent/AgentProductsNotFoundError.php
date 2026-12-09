<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Error\ErrorObject;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface AgentProductsNotFoundError extends ErrorObject
{
    public const FIELD_UNRESOLVED_PRODUCTS = 'unresolvedProducts';

    /**

     * @return null|string
     */
    public function getCode();

    /**
     * <p>Plain text description of the error.</p>
     *

     * @return null|string
     */
    public function getMessage();

    /**
     * <p>Products that Intake could not match or skipped, with their identifiers. Empty if the source list had no lines.</p>
     *

     * @return null|AgentUnresolvedProductCollection
     */
    public function getUnresolvedProducts();

    /**
     * @param ?string $message
     */
    public function setMessage(?string $message): void;

    /**
     * @param ?AgentUnresolvedProductCollection $unresolvedProducts
     */
    public function setUnresolvedProducts(?AgentUnresolvedProductCollection $unresolvedProducts): void;
}
