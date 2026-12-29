<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Project;

use Commercetools\Api\Models\Project\ProjectUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends ProjectUpdateActionCollection<ProjectSetExternalIdpSettingsAction>
 * @method ProjectSetExternalIdpSettingsAction current()
 * @method ProjectSetExternalIdpSettingsAction end()
 * @method ProjectSetExternalIdpSettingsAction at($offset)
 */
class ProjectSetExternalIdpSettingsActionCollection extends ProjectUpdateActionCollection
{
    /**
     * @psalm-assert ProjectSetExternalIdpSettingsAction $value
     * @psalm-param ProjectSetExternalIdpSettingsAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return ProjectSetExternalIdpSettingsActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof ProjectSetExternalIdpSettingsAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?ProjectSetExternalIdpSettingsAction
     */
    protected function mapper()
    {
        return function (?int $index): ?ProjectSetExternalIdpSettingsAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var ProjectSetExternalIdpSettingsAction $data */
                $data = ProjectSetExternalIdpSettingsActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
