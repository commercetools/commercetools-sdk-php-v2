<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Api\Models\Project\IdpClientCredentialsCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends IdpClientCredentialsCollection<IdpClientSecretPost>
 * @method IdpClientSecretPost current()
 * @method IdpClientSecretPost end()
 * @method IdpClientSecretPost at($offset)
 */
class IdpClientSecretPostCollection extends IdpClientCredentialsCollection
{
    /**
     * @psalm-assert IdpClientSecretPost $value
     * @psalm-param IdpClientSecretPost|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return IdpClientSecretPostCollection
     */
    public function add($value)
    {
        if (!$value instanceof IdpClientSecretPost) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?IdpClientSecretPost
     */
    protected function mapper()
    {
        return function (?int $index): ?IdpClientSecretPost {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var IdpClientSecretPost $data */
                $data = IdpClientSecretPostModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
