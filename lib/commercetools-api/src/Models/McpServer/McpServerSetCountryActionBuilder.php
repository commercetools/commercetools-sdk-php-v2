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
 * @implements Builder<McpServerSetCountryAction>
 */
final class McpServerSetCountryActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $country;

    /**
     * <p>New country to set.</p>
     *

     * @return null|string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * @param ?string $country
     * @return $this
     */
    public function withCountry(?string $country)
    {
        $this->country = $country;

        return $this;
    }


    public function build(): McpServerSetCountryAction
    {
        return new McpServerSetCountryActionModel(
            $this->country
        );
    }

    public static function of(): McpServerSetCountryActionBuilder
    {
        return new self();
    }
}
