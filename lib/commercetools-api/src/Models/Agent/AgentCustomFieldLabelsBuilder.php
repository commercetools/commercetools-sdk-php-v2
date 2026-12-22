<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\Agent;

use Commercetools\Base\Builder;
use Commercetools\Base\MapperMap;
use stdClass;

/**
 * @implements Builder<AgentCustomFieldLabels>
 * @extends MapperMap<AgentCustomFieldLabels>
 */
final class AgentCustomFieldLabelsBuilder extends MapperMap implements Builder
{
    /**
     * @psalm-return callable(string):?AgentCustomFieldLabels
     */
    protected function mapper()
    {
        return
            /**
             * @psalm-return ?AgentCustomFieldLabels
             */
            function (string $key) {
                $data = $this->get($key);
                if ($data instanceof stdClass) {
                    $data = AgentCustomFieldLabelsModel::of($data);
                }
                return $data;
            };
    }

    /**
     * @return AgentCustomFieldLabels
     */
    public function build()
    {
        return new AgentCustomFieldLabelsModel($this->toArray());
    }
}
