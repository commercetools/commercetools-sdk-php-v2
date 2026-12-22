<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<TaxCategoryRemoveTaxClassAction>
 */
final class TaxCategoryRemoveTaxClassActionBuilder implements Builder
{
    /**

     * @var ?string
     */
    private $taxClass;

    /**
     * <p>Key of the tax class to remove.</p>
     * <p>If the TaxCategory has no tax class with this key, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *

     * @return null|string
     */
    public function getTaxClass()
    {
        return $this->taxClass;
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


    public function build(): TaxCategoryRemoveTaxClassAction
    {
        return new TaxCategoryRemoveTaxClassActionModel(
            $this->taxClass
        );
    }

    public static function of(): TaxCategoryRemoveTaxClassActionBuilder
    {
        return new self();
    }
}
