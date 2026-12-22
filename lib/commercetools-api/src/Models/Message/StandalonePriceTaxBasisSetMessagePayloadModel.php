<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Message;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class StandalonePriceTaxBasisSetMessagePayloadModel extends JsonObjectModel implements StandalonePriceTaxBasisSetMessagePayload
{
    public const DISCRIMINATOR_VALUE = 'StandalonePriceTaxBasisSet';
    /**
     *
     * @var ?string
     */
    protected $type;

    /**
     *
     * @var ?string
     */
    protected $taxBasis;

    /**
     *
     * @var ?string
     */
    protected $oldTaxBasis;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $taxBasis = null,
        ?string $oldTaxBasis = null,
        ?string $type = null
    ) {
        $this->taxBasis = $taxBasis;
        $this->oldTaxBasis = $oldTaxBasis;
        $this->type = $type ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getType()
    {
        if (is_null($this->type)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_TYPE);
            if (is_null($data)) {
                return null;
            }
            $this->type = (string) $data;
        }

        return $this->type;
    }

    /**
     * <p><code>taxBasis</code> value of the <a href="ctp:api:type:StandalonePrice">StandalonePrice</a> after the <a href="ctp:api:type:StandalonePriceSetTaxBasisAction">Set Tax Basis</a> update action.</p>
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
     * <p><code>taxBasis</code> value of the <a href="ctp:api:type:StandalonePrice">StandalonePrice</a> before the <a href="ctp:api:type:StandalonePriceSetTaxBasisAction">Set Tax Basis</a> update action.</p>
     *
     *
     * @return null|string
     */
    public function getOldTaxBasis()
    {
        if (is_null($this->oldTaxBasis)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_OLD_TAX_BASIS);
            if (is_null($data)) {
                return null;
            }
            $this->oldTaxBasis = (string) $data;
        }

        return $this->oldTaxBasis;
    }


    /**
     * @param ?string $taxBasis
     */
    public function setTaxBasis(?string $taxBasis): void
    {
        $this->taxBasis = $taxBasis;
    }

    /**
     * @param ?string $oldTaxBasis
     */
    public function setOldTaxBasis(?string $oldTaxBasis): void
    {
        $this->oldTaxBasis = $oldTaxBasis;
    }
}
