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
 * @extends GraphQLErrorObjectCollection<GraphQLLanguageNotConfiguredError>
 * @method GraphQLLanguageNotConfiguredError current()
 * @method GraphQLLanguageNotConfiguredError end()
 * @method GraphQLLanguageNotConfiguredError at($offset)
 */
class GraphQLLanguageNotConfiguredErrorCollection extends GraphQLErrorObjectCollection
{
    /**
     * @psalm-assert GraphQLLanguageNotConfiguredError $value
     * @psalm-param GraphQLLanguageNotConfiguredError|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return GraphQLLanguageNotConfiguredErrorCollection
     */
    public function add($value)
    {
        if (!$value instanceof GraphQLLanguageNotConfiguredError) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?GraphQLLanguageNotConfiguredError
     */
    protected function mapper()
    {
        return function (?int $index): ?GraphQLLanguageNotConfiguredError {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var GraphQLLanguageNotConfiguredError $data */
                $data = GraphQLLanguageNotConfiguredErrorModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
