<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface McpServerSetLocaleAction extends McpServerUpdateAction
{
    public const FIELD_LOCALE = 'locale';

    /**
     * <p>New locale to set. Must be one of the Store's languages, or one of the Project's languages if the Store restricts none.</p>
     *

     * @return null|string
     */
    public function getLocale();

    /**
     * @param ?string $locale
     */
    public function setLocale(?string $locale): void;
}
