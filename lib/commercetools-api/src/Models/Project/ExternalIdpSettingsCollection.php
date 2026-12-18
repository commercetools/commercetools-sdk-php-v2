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
 * @extends MapperSequence<ExternalIdpSettings>
 * @method ExternalIdpSettings current()
 * @method ExternalIdpSettings end()
 * @method ExternalIdpSettings at($offset)
 */
class ExternalIdpSettingsCollection extends MapperSequence
{
    /**
     * @psalm-assert ExternalIdpSettings $value
     * @psalm-param ExternalIdpSettings|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ExternalIdpSettingsCollection
     */
    public function add($value)
    {
        if (!$value instanceof ExternalIdpSettings) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ExternalIdpSettings
     */
    protected function mapper()
    {
        return function (?int $index): ?ExternalIdpSettings {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ExternalIdpSettings $data */
                $data = ExternalIdpSettingsModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
