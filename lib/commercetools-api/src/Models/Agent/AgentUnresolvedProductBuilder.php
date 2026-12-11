<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<AgentUnresolvedProduct>
 */
final class AgentUnresolvedProductBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $product;

    /**

     * @var ?array
     */
    private $identifiers;

    /**

     * @var ?string
     */
    private $reason;

    /**
     * <p>The requested Product, as it appeared in the input.</p>
     *

     * @return null|string
     */
    public function getProduct()
    {
        return $this->product;
    }

    /**
     * <p>Identifiers associated with the requested Product. The array can be empty.</p>
     * <p>If <code>reason</code> is set, Intake skipped the line without searching, and the array contains the SKU of the line, if it has one. Otherwise, Intake sends each identifier to Product Search as free text without classifying it, or uses the search term if no identifier is available.</p>
     *

     * @return null|array
     */
    public function getIdentifiers()
    {
        return $this->identifiers;
    }

    /**
     * <p>Reason why Intake skipped the line before searching. Omitted if Intake searched for the Product.</p>
     *

     * @return null|string
     */
    public function getReason()
    {
        return $this->reason;
    }

    /**
     * @param ?string $product
     * @return $this
     */
    public function withProduct(?string $product)
    {
        $this->product = $product;

        return $this;
    }

    /**
     * @param ?array $identifiers
     * @return $this
     */
    public function withIdentifiers(?array $identifiers)
    {
        $this->identifiers = $identifiers;

        return $this;
    }

    /**
     * @param ?string $reason
     * @return $this
     */
    public function withReason(?string $reason)
    {
        $this->reason = $reason;

        return $this;
    }


    public function build(): AgentUnresolvedProduct
    {
        return new AgentUnresolvedProductModel(
            $this->product,
            $this->identifiers,
            $this->reason
        );
    }

    public static function of(): AgentUnresolvedProductBuilder
    {
        return new self();
    }
}
