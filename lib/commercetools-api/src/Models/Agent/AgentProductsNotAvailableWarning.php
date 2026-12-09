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

interface AgentProductsNotAvailableWarning extends WarningObject
{
    public const FIELD_UNAVAILABLE_PRODUCTS = 'unavailableProducts';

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
     * <p>SKUs that are not available in the bound Store, with the requested Products that resolved to each SKU.</p>
     *

     * @return null|AgentUnavailableProductCollection
     */
    public function getUnavailableProducts();

    /**
     * @param ?string $message
     */
    public function setMessage(?string $message): void;

    /**
     * @param ?AgentUnavailableProductCollection $unavailableProducts
     */
    public function setUnavailableProducts(?AgentUnavailableProductCollection $unavailableProducts): void;
}
