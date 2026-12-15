<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\CartDiscount;

use Commercetools\Base\Builder;
use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @implements Builder<CartDiscountSetParticipateInBestDealSelectionAction>
 */
final class CartDiscountSetParticipateInBestDealSelectionActionBuilder implements Builder
{
    /**

     * @var ?bool
     */
    private $participateInBestDealSelection;

    /**
     * <p>Whether the Cart Discount competes against Product Discounts when selecting the <a href="/api/pricing-and-discounts-overview#best-deal">best deal</a>.</p>
     * <p>If <code>false</code>, the Cart Discount is excluded from competing, and is applied on top of the discount type that offers the best deal.</p>
     * <p>This is effective only if the <a href="ctp:api:type:DiscountCombinationMode">DiscountCombinationMode</a> of the <a href="ctp:api:type:Project">Project</a> is <code>BestDeal</code> and the Cart Discount targets (Custom) Line Items.</p>
     *

     * @return null|bool
     */
    public function getParticipateInBestDealSelection()
    {
        return $this->participateInBestDealSelection;
    }

    /**
     * @param ?bool $participateInBestDealSelection
     * @return $this
     */
    public function withParticipateInBestDealSelection(?bool $participateInBestDealSelection)
    {
        $this->participateInBestDealSelection = $participateInBestDealSelection;

        return $this;
    }


    public function build(): CartDiscountSetParticipateInBestDealSelectionAction
    {
        return new CartDiscountSetParticipateInBestDealSelectionActionModel(
            $this->participateInBestDealSelection
        );
    }

    public static function of(): CartDiscountSetParticipateInBestDealSelectionActionBuilder
    {
        return new self();
    }
}
