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
 * @implements Builder<McpServerSetLocaleAction>
 */
final class McpServerSetLocaleActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $locale;

    /**
     * <p>New locale to set. Must be one of the Store's languages, or one of the Project's languages if the Store restricts none.</p>
     *

     * @return null|string
     */
    public function getLocale()
    {
        return $this->locale;
    }

    /**
     * @param ?string $locale
     * @return $this
     */
    public function withLocale(?string $locale)
    {
        $this->locale = $locale;

        return $this;
    }


    public function build(): McpServerSetLocaleAction
    {
        return new McpServerSetLocaleActionModel(
            $this->locale
        );
    }

    public static function of(): McpServerSetLocaleActionBuilder
    {
        return new self();
    }
}
