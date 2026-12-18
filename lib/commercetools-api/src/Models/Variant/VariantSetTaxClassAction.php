<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Variant;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;

interface VariantSetTaxClassAction extends VariantUpdateAction
{
    public const FIELD_TAX_CLASS = 'taxClass';
    public const FIELD_STAGED = 'staged';

    /**
     * <p>Key of the tax class to set. If omitted, any existing value is removed and the <code>taxClass</code> of the Product applies.</p>
     *

     * @return null|string
     */
    public function getTaxClass();

    /**
     * <p>Whether only the staged <code>taxClass</code> is set. If <code>false</code>, both the current and staged <code>taxClass</code> are set.</p>
     *

     * @return null|bool
     */
    public function getStaged();

    /**
     * @param ?string $taxClass
     */
    public function setTaxClass(?string $taxClass): void;

    /**
     * @param ?bool $staged
     */
    public function setStaged(?bool $staged): void;
}
