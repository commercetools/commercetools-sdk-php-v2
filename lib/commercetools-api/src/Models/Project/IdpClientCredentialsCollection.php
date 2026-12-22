<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Base\MapperSequence;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @template T of IdpClientCredentials
 * @extends MapperSequence<T>
 * @psalm-method T current()
 * @psalm-method T end()
 * @psalm-method T at($offset)
 * @method IdpClientCredentials current()
 * @method IdpClientCredentials end()
 * @method IdpClientCredentials at($offset)
 */
class IdpClientCredentialsCollection extends MapperSequence
{
    /**
     * @psalm-assert T $value
     * @psalm-param T|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return IdpClientCredentialsCollection
     */
    public function add($value)
    {
        if (!$value instanceof IdpClientCredentials) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?T
     */
    protected function mapper()
    {
        return function (?int $index): ?IdpClientCredentials {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var T $data */
                $data = IdpClientCredentialsModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
