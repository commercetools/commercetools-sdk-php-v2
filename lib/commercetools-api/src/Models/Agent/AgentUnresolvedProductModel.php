<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class AgentUnresolvedProductModel extends JsonObjectModel implements AgentUnresolvedProduct
{
    /**
     *
     * @var ?string
     */
    protected $product;

    /**
     *
     * @var ?array
     */
    protected $identifiers;

    /**
     *
     * @var ?string
     */
    protected $reason;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $product = null,
        ?array $identifiers = null,
        ?string $reason = null
    ) {
        $this->product = $product;
        $this->identifiers = $identifiers;
        $this->reason = $reason;
    }

    /**
     * <p>The requested Product, as it appeared in the input.</p>
     *
     *
     * @return null|string
     */
    public function getProduct()
    {
        if (is_null($this->product)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_PRODUCT);
            if (is_null($data)) {
                return null;
            }
            $this->product = (string) $data;
        }

        return $this->product;
    }

    /**
     * <p>Identifiers associated with the requested Product. The array can be empty.</p>
     * <p>If <code>reason</code> is set, Intake skipped the line without searching, and the array contains the SKU of the line, if it has one. Otherwise, Intake sends each identifier to Product Search as free text without classifying it, or uses the search term if no identifier is available.</p>
     *
     *
     * @return null|array
     */
    public function getIdentifiers()
    {
        if (is_null($this->identifiers)) {
            /** @psalm-var ?list<mixed> $data */
            $data = $this->raw(self::FIELD_IDENTIFIERS);
            if (is_null($data)) {
                return null;
            }
            $this->identifiers = $data;
        }

        return $this->identifiers;
    }

    /**
     * <p>Reason why Intake skipped the line before searching. Omitted if Intake searched for the Product.</p>
     *
     *
     * @return null|string
     */
    public function getReason()
    {
        if (is_null($this->reason)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_REASON);
            if (is_null($data)) {
                return null;
            }
            $this->reason = (string) $data;
        }

        return $this->reason;
    }


    /**
     * @param ?string $product
     */
    public function setProduct(?string $product): void
    {
        $this->product = $product;
    }

    /**
     * @param ?array $identifiers
     */
    public function setIdentifiers(?array $identifiers): void
    {
        $this->identifiers = $identifiers;
    }

    /**
     * @param ?string $reason
     */
    public function setReason(?string $reason): void
    {
        $this->reason = $reason;
    }
}
