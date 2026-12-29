<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Variant;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<VariantSetTaxClassAction>
 */
final class VariantSetTaxClassActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxClass;

    /**

     * @var ?bool
     */
    private $staged;

    /**
     * <p>Key of the tax class to set. If omitted, any existing value is removed and the <code>taxClass</code> of the Product applies.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
    }

    /**
     * <p>Whether only the staged <code>taxClass</code> is set. If <code>false</code>, both the current and staged <code>taxClass</code> are set.</p>
     *

     * @return null|bool
     */
    public function getStaged()
    {
        return $this->staged;
    }

    /**
     * @param ?string $taxClass
     * @return $this
     */
    public function withTaxClass(?string $taxClass)
    {
        $this->taxClass = $taxClass;

        return $this;
    }

    /**
     * @param ?bool $staged
     * @return $this
     */
    public function withStaged(?bool $staged)
    {
        $this->staged = $staged;

        return $this;
    }


    public function build(): VariantSetTaxClassAction
    {
        return new VariantSetTaxClassActionModel(
            $this->taxClass,
            $this->staged
        );
    }

    public static function of(): VariantSetTaxClassActionBuilder
    {
        return new self();
    }
}
