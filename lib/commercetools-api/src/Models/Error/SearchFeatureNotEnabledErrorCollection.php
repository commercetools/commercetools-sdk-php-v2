<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Error;

use Commercetools\Api\Models\Error\ErrorObjectCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ErrorObjectCollection<SearchFeatureNotEnabledError>
 * @method SearchFeatureNotEnabledError current()
 * @method SearchFeatureNotEnabledError end()
 * @method SearchFeatureNotEnabledError at($offset)
 */
class SearchFeatureNotEnabledErrorCollection extends ErrorObjectCollection
{
    /**
     * @psalm-assert SearchFeatureNotEnabledError $value
     * @psalm-param SearchFeatureNotEnabledError|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return SearchFeatureNotEnabledErrorCollection
     */
    public function add($value)
    {
        if (!$value instanceof SearchFeatureNotEnabledError) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?SearchFeatureNotEnabledError
     */
    protected function mapper()
    {
        return function (?int $index): ?SearchFeatureNotEnabledError {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var SearchFeatureNotEnabledError $data */
                $data = SearchFeatureNotEnabledErrorModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
