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
 * @extends IdpClientCredentialsCollection<IdpClientSecretBasic>
 * @method IdpClientSecretBasic current()
 * @method IdpClientSecretBasic end()
 * @method IdpClientSecretBasic at($offset)
 */
class IdpClientSecretBasicCollection extends IdpClientCredentialsCollection
{
    /**
     * @psalm-assert IdpClientSecretBasic $value
     * @psalm-param IdpClientSecretBasic|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return IdpClientSecretBasicCollection
     */
    public function add($value)
    {
        if (!$value instanceof IdpClientSecretBasic) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?IdpClientSecretBasic
     */
    protected function mapper()
    {
        return function (?int $index): ?IdpClientSecretBasic {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var IdpClientSecretBasic $data */
                $data = IdpClientSecretBasicModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
