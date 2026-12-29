<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\ProductSearch;

use Commercetools\Base\MapperSequence;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends MapperSequence<ProductSearchUserQuery>
 * @method ProductSearchUserQuery current()
 * @method ProductSearchUserQuery end()
 * @method ProductSearchUserQuery at($offset)
 */
class ProductSearchUserQueryCollection extends MapperSequence
{
    /**
     * @psalm-assert ProductSearchUserQuery $value
     * @psalm-param ProductSearchUserQuery|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProductSearchUserQueryCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProductSearchUserQuery) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProductSearchUserQuery
     */
    protected function mapper()
    {
        return function (?int $index): ?ProductSearchUserQuery {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProductSearchUserQuery $data */
                $data = ProductSearchUserQueryModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
