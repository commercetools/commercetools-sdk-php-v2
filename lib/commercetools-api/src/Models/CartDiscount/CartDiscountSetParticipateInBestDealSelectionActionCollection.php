<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\CartDiscount;

use Commercetools\Api\Models\CartDiscount\CartDiscountUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends CartDiscountUpdateActionCollection<CartDiscountSetParticipateInBestDealSelectionAction>
 * @method CartDiscountSetParticipateInBestDealSelectionAction current()
 * @method CartDiscountSetParticipateInBestDealSelectionAction end()
 * @method CartDiscountSetParticipateInBestDealSelectionAction at($offset)
 */
class CartDiscountSetParticipateInBestDealSelectionActionCollection extends CartDiscountUpdateActionCollection
{
    /**
     * @psalm-assert CartDiscountSetParticipateInBestDealSelectionAction $value
     * @psalm-param CartDiscountSetParticipateInBestDealSelectionAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return CartDiscountSetParticipateInBestDealSelectionActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof CartDiscountSetParticipateInBestDealSelectionAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?CartDiscountSetParticipateInBestDealSelectionAction
     */
    protected function mapper()
    {
        return function (?int $index): ?CartDiscountSetParticipateInBestDealSelectionAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var CartDiscountSetParticipateInBestDealSelectionAction $data */
                $data = CartDiscountSetParticipateInBestDealSelectionActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
