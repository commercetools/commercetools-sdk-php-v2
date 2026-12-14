<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Error;

use Commercetools\Api\Models\Error\GraphQLErrorObjectCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends GraphQLErrorObjectCollection<GraphQLSearchFeatureNotEnabledError>
 * @method GraphQLSearchFeatureNotEnabledError current()
 * @method GraphQLSearchFeatureNotEnabledError end()
 * @method GraphQLSearchFeatureNotEnabledError at($offset)
 */
class GraphQLSearchFeatureNotEnabledErrorCollection extends GraphQLErrorObjectCollection
{
    /**
     * @psalm-assert GraphQLSearchFeatureNotEnabledError $value
     * @psalm-param GraphQLSearchFeatureNotEnabledError|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return GraphQLSearchFeatureNotEnabledErrorCollection
     */
    public function add($value)
    {
        if (!$value instanceof GraphQLSearchFeatureNotEnabledError) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?GraphQLSearchFeatureNotEnabledError
     */
    protected function mapper()
    {
        return function (?int $index): ?GraphQLSearchFeatureNotEnabledError {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var GraphQLSearchFeatureNotEnabledError $data */
                $data = GraphQLSearchFeatureNotEnabledErrorModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
