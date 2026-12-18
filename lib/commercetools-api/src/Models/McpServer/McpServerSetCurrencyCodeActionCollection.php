<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\McpServer;

use Commercetools\Api\Models\McpServer\McpServerUpdateActionCollection;
use Commercetools\Exception\InvalidArgumentException;
use stdClass;

/**
 * @extends McpServerUpdateActionCollection<McpServerSetCurrencyCodeAction>
 * @method McpServerSetCurrencyCodeAction current()
 * @method McpServerSetCurrencyCodeAction end()
 * @method McpServerSetCurrencyCodeAction at($offset)
 */
class McpServerSetCurrencyCodeActionCollection extends McpServerUpdateActionCollection
{
    /**
     * @psalm-assert McpServerSetCurrencyCodeAction $value
     * @psalm-param McpServerSetCurrencyCodeAction|stdClass $value
     * @throws InvalidArgumentException
     *
     * @return McpServerSetCurrencyCodeActionCollection
     */
    public function add($value)
    {
        if (!$value instanceof McpServerSetCurrencyCodeAction) {
            throw new InvalidArgumentException();
        }
        $this->store($value);

        return $this;
    }

    /**
     * @psalm-return callable(int):?McpServerSetCurrencyCodeAction
     */
    protected function mapper()
    {
        return function (?int $index): ?McpServerSetCurrencyCodeAction {
            $data = $this->get($index);
            if ($data instanceof stdClass) {
                /** @var McpServerSetCurrencyCodeAction $data */
                $data = McpServerSetCurrencyCodeActionModel::of($data);
                $this->set($data, $index);
            }

            return $data;
        };
    }
}
