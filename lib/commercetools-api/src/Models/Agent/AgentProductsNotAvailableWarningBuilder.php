<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Api\Models\Warning\WarningObject;
use Commercetools\Api\Models\Warning\WarningObjectBuilder;
use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<AgentProductsNotAvailableWarning>
 */
final class AgentProductsNotAvailableWarningBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $message;

    /**

     * @var ?AgentUnavailableProductCollection
     */
    private $unavailableProducts;

    /**
     * <p>Plain text description of the omitted Products.</p>
     *

     * @return null|string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * <p>SKUs that are not available in the bound Store, with the requested Products that resolved to each SKU.</p>
     *

     * @return null|AgentUnavailableProductCollection
     */
    public function getUnavailableProducts()
    {
        return $this->unavailableProducts;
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
     * @param ?AgentUnavailableProductCollection $unavailableProducts
     * @return $this
     */
    public function withUnavailableProducts(?AgentUnavailableProductCollection $unavailableProducts)
    {
        $this->unavailableProducts = $unavailableProducts;

        return $this;
    }


    public function build(): AgentProductsNotAvailableWarning
    {
        return new AgentProductsNotAvailableWarningModel(
            $this->message,
            $this->unavailableProducts
        );
    }

    public static function of(): AgentProductsNotAvailableWarningBuilder
    {
        return new self();
    }
}
