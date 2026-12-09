<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObject;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface AgentProductsNotFoundWarning extends WarningObject
{
    public const FIELD_UNRESOLVED_PRODUCTS = 'unresolvedProducts';

    /**

     * @return null|string
     */
    public function getCode();

    /**
     * <p>Plain text description of the omitted Products.</p>
     *

     * @return null|string
     */
    public function getMessage();

    /**
     * <p>Products that Intake could not match or skipped, with their identifiers. Doesn't include Products that are not available in the bound Store. Empty if the warning is returned only for unavailable Products.</p>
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
