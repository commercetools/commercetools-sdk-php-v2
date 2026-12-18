<?php

declare(strict_types=1);
/**
 * This file has been auto generated
 * Do not change it.
 */

namespace Commercetools\Api\Models\TaxCategory;

use Commercetools\Base\DateTimeImmutableCollection;
use Commercetools\Base\JsonObject;
use Commercetools\Base\JsonObjectModel;
use Commercetools\Base\MapperFactory;
use stdClass;

/**
 * @internal
 */
final class TaxCategoryChangeManagedTaxRateActionModel extends JsonObjectModel implements TaxCategoryChangeManagedTaxRateAction
{
    public const DISCRIMINATOR_VALUE = 'changeManagedTaxRate';
    /**
     *
     * @var ?string
     */
    protected $action;

    /**
     *
     * @var ?string
     */
    protected $key;

    /**
     *
     * @var ?ManagedTaxRateDraft
     */
    protected $rate;


    /**
     * @psalm-suppress MissingParamType
     */
    public function __construct(
        ?string $key = null,
        ?ManagedTaxRateDraft $rate = null,
        ?string $action = null
    ) {
        $this->key = $key;
        $this->rate = $rate;
        $this->action = $action ?? self::DISCRIMINATOR_VALUE;
    }

    /**
     *
     * @return null|string
     */
    public function getAction()
    {
        if (is_null($this->action)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_ACTION);
            if (is_null($data)) {
                return null;
            }
            $this->action = (string) $data;
        }

        return $this->action;
    }

    /**
     * <p><code>key</code> of the ManagedTaxRates to update.</p>
     *
     *
     * @return null|string
     */
    public function getKey()
    {
        if (is_null($this->key)) {
            /** @psalm-var ?string $data */
            $data = $this->raw(self::FIELD_KEY);
            if (is_null($data)) {
                return null;
            }
            $this->key = (string) $data;
        }

        return $this->key;
    }

    /**
     * <p>New values of the TaxRate. The <code>country</code> and <code>state</code> identify the TaxRate to change.</p>
     * <p>If the ManagedTaxRates have no TaxRate for the <code>key</code>, <code>country</code>, and <code>state</code>, an <a href="ctp:api:type:InvalidOperationError">InvalidOperation</a> error is returned.</p>
     *
     *
     * @return null|ManagedTaxRateDraft
     */
    public function getRate()
    {
        if (is_null($this->rate)) {
            /** @psalm-var stdClass|array<string, mixed>|null $data */
            $data = $this->raw(self::FIELD_RATE);
            if (is_null($data)) {
                return null;
            }

            $this->rate = ManagedTaxRateDraftModel::of($data);
        }

        return $this->rate;
    }


    /**
     * @param ?string $key
     */
    public function setKey(?string $key): void
    {
        $this->key = $key;
    }

    /**
     * @param ?ManagedTaxRateDraft $rate
     */
    public function setRate(?ManagedTaxRateDraft $rate): void
    {
        $this->rate = $rate;
    }
}
