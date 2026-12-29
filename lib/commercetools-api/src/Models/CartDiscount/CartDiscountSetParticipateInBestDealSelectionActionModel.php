<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\CartDiscount;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class CartDiscountSetParticipateInBestDealSelectionActionModel extends JsonObjectModel implements CartDiscountSetParticipateInBestDealSelectionAction
{
    public const DISCRIMINATOR_VALUE = 'setParticipateInBestDealSelection';
    /**
     *
     * @var ?string
     */
    protected $action;

    /**
     *
     * @var ?bool
     */
    protected $participateInBestDealSelection;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?bool $participateInBestDealSelection = null,
        ?string $action = null
    ) {
        $this->participateInBestDealSelection = $participateInBestDealSelection;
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
     * <p>Whether the Cart Discount competes against Product Discounts when selecting the <a href="/api/pricing-and-discounts-overview#best-deal">best deal</a>.</p>
     * <p>If <code>false</code>, the Cart Discount is excluded from competing, and is applied on top of the discount type that offers the best deal.</p>
     * <p>This is effective only if the <a href="ctp:api:type:DiscountCombinationMode">DiscountCombinationMode</a> of the <a href="ctp:api:type:Project">Project</a> is <code>BestDeal</code> and the Cart Discount targets (Custom) Line Items.</p>
     *
     *
     * @return null|bool
     */
    public function getParticipateInBestDealSelection()
    {
        if (is_null($this->participateInBestDealSelection)) {
            /** @psalm-var ?bool $data */
            $data = $this->raw(self::FIELD_PARTICIPATE_IN_BEST_DEAL_SELECTION);
            if (is_null($data)) {
                return null;
            }
            $this->participateInBestDealSelection = (bool) $data;
        }

        return $this->participateInBestDealSelection;
    }


    /**
     * @param ?bool $participateInBestDealSelection
     */
    public function setParticipateInBestDealSelection(?bool $participateInBestDealSelection): void
    {
        $this->participateInBestDealSelection = $participateInBestDealSelection;
    }
}
