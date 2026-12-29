<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface McpServerSetCountryAction extends McpServerUpdateAction
{
    public const FIELD_COUNTRY = 'country';

    /**
     * <p>New country to set.</p>
     *

     * @return null|string
     */
    public function getCountry();

    /**
     * @param ?string $country
     */
    public function setCountry(?string $country): void;
}
