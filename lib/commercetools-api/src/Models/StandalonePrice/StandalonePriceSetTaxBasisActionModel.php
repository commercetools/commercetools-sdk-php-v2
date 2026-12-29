<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\StandalonePrice;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class StandalonePriceSetTaxBasisActionModel extends JsonObjectModel implements StandalonePriceSetTaxBasisAction
{
    public const DISCRIMINATOR_VALUE = 'setTaxBasis';
    /**
     *
     * @var ?string
     */
    protected $action;

    /**
     *
     * @var ?string
     */
    protected $taxBasis;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $taxBasis = null,
        ?string $action = null
    ) {
        $this->taxBasis = $taxBasis;
        $this->action = $action ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getAction()
    {
        if (is_null($this->action)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_ACTION);
            if (is_null($data)) {
                return null;
            }
            $this->action = (string) $data;
        }

        return $this->action;
    }

    /**
     * <p>Value to set. If omitted, any existing value is removed, and <code>includedInPrice</code> of the <a href="ctp:api:type:TaxRate">TaxRate</a> determines whether the Price includes tax.</p>
     *
     *
     * @return null|string
     */
    public function getTaxBasis()
    {
        if (is_null($this->taxBasis)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TAX_BASIS);
            if (is_null($data)) {
                return null;
            }
            $this->taxBasis = (string) $data;
        }

        return $this->taxBasis;
    }


    /**
     * @param ?string $taxBasis
     */
    public function setTaxBasis(?string $taxBasis): void
    {
        $this->taxBasis = $taxBasis;
    }
}
