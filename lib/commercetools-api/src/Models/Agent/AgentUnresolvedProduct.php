<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface AgentUnresolvedProduct extends JsonObject
{
    public const FIELD_PRODUCT = 'product';
    public const FIELD_IDENTIFIERS = 'identifiers';
    public const FIELD_REASON = 'reason';

    /**
     * <p>The requested Product, as it appeared in the input.</p>
     *

     * @return null|string
     */
    public function getProduct();

    /**
     * <p>Identifiers associated with the requested Product. The array can be empty.</p>
     * <p>If <code>reason</code> is set, Intake skipped the line without searching, and the array contains the SKU of the line, if it has one. Otherwise, Intake sends each identifier to Product Search as free text without classifying it, or uses the search term if no identifier is available.</p>
     *

     * @return null|array
     */
    public function getIdentifiers();

    /**
     * <p>Reason why Intake skipped the line before searching. Omitted if Intake searched for the Product.</p>
     *

     * @return null|string
     */
    public function getReason();

    /**
     * @param ?string $product
     */
    public function setProduct(?string $product): void;

    /**
     * @param ?array $identifiers
     */
    public function setIdentifiers(?array $identifiers): void;

    /**
     * @param ?string $reason
     */
    public function setReason(?string $reason): void;
}
