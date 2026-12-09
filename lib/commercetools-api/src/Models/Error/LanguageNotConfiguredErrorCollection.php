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
 * @extends ErrorObjectCollection<LanguageNotConfiguredError>
 * @method LanguageNotConfiguredError current()
 * @method LanguageNotConfiguredError end()
 * @method LanguageNotConfiguredError at($offset)
 */
class LanguageNotConfiguredErrorCollection extends ErrorObjectCollection
{
    /**
     * @psalm-assert LanguageNotConfiguredError $value
     * @psalm-param LanguageNotConfiguredError|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return LanguageNotConfiguredErrorCollection
     */
    public function add($value)
    {
        if (!$value instanceof LanguageNotConfiguredError) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?LanguageNotConfiguredError
     */
    protected function mapper()
    {
        return function (?int $index): ?LanguageNotConfiguredError {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var LanguageNotConfiguredError $data */
                $data = LanguageNotConfiguredErrorModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
