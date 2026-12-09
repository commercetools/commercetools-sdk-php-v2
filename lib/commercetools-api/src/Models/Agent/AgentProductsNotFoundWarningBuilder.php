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
 * @implements Builder<AgentProductsNotFoundWarning>
 */
final class AgentProductsNotFoundWarningBuilder implements Builder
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
     * <p>Plain text description of the omitted Products.</p>
     *

     * @return null|string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * <p>Products that Intake could not match or skipped, with their identifiers. Doesn't include Products that are not available in the bound Store. Empty if the warning is returned only for unavailable Products.</p>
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


    public function build(): AgentProductsNotFoundWarning
    {
        return new AgentProductsNotFoundWarningModel(
            $this->message,
            $this->unresolvedProducts
        );
    }

    public static function of(): AgentProductsNotFoundWarningBuilder
    {
        return new self();
    }
}
